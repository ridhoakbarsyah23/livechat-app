const express = require('express');

const app = express();

const http = require('http').createServer(app);

const io = require('socket.io')(http, {

    cors: {
        origin: "*"
    }
});

/**
 * ONLINE AGENTS
 */
let onlineAgents = [];

/**
 * CONNECTION
 */
io.on('connection', (socket) => {

    console.log(
        'CONNECTED:',
        socket.id
    );

    /**
     * JOIN ROOM
     */
    socket.on('join-room', (room) => {

        room = String(room);

        socket.join(room);

        console.log(
            'JOIN ROOM:',
            room
        );
    });

    /**
     * AGENT ONLINE
     */
    socket.on('agent-online', (agent) => {

        const exists = onlineAgents.find(

            item =>
                item.agent.id == agent.id
        );

        if(!exists){

            onlineAgents.push({

                socket_id: socket.id,

                agent: agent
            });
        }

        console.log(
            'ONLINE AGENTS:',
            onlineAgents.length
        );
    });

    /**
     * FIND AGENT
     */
    socket.on('find-agent', (data) => {

        console.log(
            'FIND AGENT:',
            data
        );

        if(onlineAgents.length > 0){

            io.emit('agent-found', {

                session_id: data.session_id
            });

            console.log(
                'AGENT FOUND'
            );
        }
    });

    /**
     * SEND MESSAGE
     */
    socket.on('send-message', (data) => {

    console.log(
        'MESSAGE:',
        data
    );

    /**
     * SEND TO ALL
     */
    io.emit(
        'receive-message',
        data
    );
});

    /**
     * TYPING
     */
    socket.on('typing', (data) => {

        socket.to(
            String(data.session_id)
        ).emit(
            'show-typing',
            data
        );
    });

    /**
     * DISCONNECT
     */
    socket.on('disconnect', () => {

        onlineAgents = onlineAgents.filter(

            item =>
                item.socket_id !== socket.id
        );

        console.log(
            'DISCONNECTED'
        );
    });
});

/**
 * RUN
 */
http.listen(3000, () => {

    console.log(
        'Socket server running on port 3000'
    );
});