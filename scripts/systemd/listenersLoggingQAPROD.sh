#!/bin/bash

#you need to change the cmd line arguments for the installer listener depending on the machine runnning it
cat << EOF > "/etc/systemd/system/logListener.service"
[Unit]
Description= Starts logging listener
After=network.target

[Service]
Type=simple
User=root
ExecStart=/bin/node /home/vboxuser/git/rabbitmqphp_example/decentral_logging/logger.js
WorkingDirectory= /home/vboxuser/
Restart=on-failure
RestartSec=5

[Install]
WantedBy=multi-user.target
EOF

chmod 644 /etc/systemd/system/logListener.service

systemctl daemon-reload

systemctl enable logListener.service

systemctl restart logListener.service

systemctl status logListener.service


