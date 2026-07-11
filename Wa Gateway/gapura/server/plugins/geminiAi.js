
import { GoogleGenerativeAI } from "@google/generative-ai";
import { manageMessagesCache } from "./pluginHelper.js";

async function geminiAiPlugin({ command, from, plugin, device }) {
    // command is the user's message
    if (!command) return { handled: false };

    try {
        const apiKey = plugin.main_data;
        if (!apiKey) {
            console.error("Gemini Plugin: Missing API Key");
            return { handled: false };
        }

        const genAI = new GoogleGenerativeAI(apiKey);
        const model = genAI.getGenerativeModel({ model: "gemini-flash-latest" });

        let dataset = "";
        try {
            // Handle extra_data format (string or object)
            const extraData = typeof plugin.extra_data === 'string'
                ? JSON.parse(plugin.extra_data)
                : plugin.extra_data;
            dataset = extraData?.dataset || "";
        } catch (e) {
            console.error("Gemini Plugin: Error parsing dataset", e);
        }

        const token = device?.[0]?.body;

        // Add user message to cache and get full history
        const rawHistory = await manageMessagesCache(token, from, 'user', command);

        // Prepare Initial Prompt (System Instruction simulation)
        // Gemini doesn't strictly support system messages in 'history' same as OpenAI, 
        // but we can prepend it as the first user message.
        const systemPrompt = dataset
            ? `Here is the data, you can learn from this dataset:\n${dataset}\n\nAnswer based on this data.`
            : "You are a helpful assistant.";

        // Construct history for Gemini
        // We start with the System Prompt (User) -> Acknowledgement (Model)
        const chatHistory = [
            {
                role: "user",
                parts: [{ text: systemPrompt }]
            },
            {
                role: "model",
                parts: [{ text: "Understood. I am ready to assist you." }]
            }
        ];

        // Append conversation history from cache
        // Filter out the *current* last message because we will send it via sendMessage
        // The rawHistory includes the command we just added.
        const historyContext = rawHistory.slice(0, -1);

        historyContext.forEach(msg => {
            const role = msg.role === 'assistant' ? 'model' : 'user';
            chatHistory.push({
                role: role,
                parts: [{ text: msg.content }]
            });
        });

        // Initialize Chat
        const chat = model.startChat({
            history: chatHistory,
            generationConfig: {
                maxOutputTokens: 1000,
            },
        });

        // Send the current message
        const result = await chat.sendMessage(command);
        const responseText = result.response.text();

        // Save assistant response to cache
        await manageMessagesCache(token, from, 'assistant', responseText);

        return {
            handled: true,
            reply: { text: responseText }
        };

    } catch (e) {
        console.error("Gemini Plugin Error:", e);
        // Don't crash the server, just return not handled or error message
        return { handled: false };
    }
}

export default geminiAiPlugin;
