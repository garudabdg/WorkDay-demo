
import fs from 'fs';

const apiKey = "AIzaSyBrOGmoheZtoCKwf2R3NSwtc9X7JD6GlMU";

async function listModels() {
    console.log("Fetching available models...");
    const url = `https://generativelanguage.googleapis.com/v1beta/models?key=${apiKey}`;
    try {
        const response = await fetch(url);
        const data = await response.json();
        const output = JSON.stringify(data, null, 2);
        fs.writeFileSync('debug_models.json', output);
        console.log("Models saved to debug_models.json");
    } catch (e) {
        console.error("Error fetching models:", e);
    }
}

listModels();
