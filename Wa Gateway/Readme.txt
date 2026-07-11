Cronjob 
usr/local/bin/php /home/pathtoprojectpresensi schedule:run >>/dev/null 2>&1

/usr/local/bin/php /home/pathwagateway schedule:run >>/dev/null 2>&1

WA_API_KEY
uxlLxWx36Q4KzaPlbFMCsuCRO7MvXn


Ubah .env pada project presesni
QUEUE_CONNECTION=database