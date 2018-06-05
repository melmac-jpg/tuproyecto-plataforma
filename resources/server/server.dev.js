// file: resources/server/server.dev.js
// include dependencies
import http from 'http';
import config from '../assets/config/config.json';

export default async function (app) {
    const server = http.Server(app);

	// get notifications application
    const notification = await ( await import(getAssetsPath('notify-realtime/notification', __dirname)) ).default(app);

	// use websokect with socket.io
    (await import('./io')).default(server, notification.sessionStore);

	// Server http listening on port 3001
	server.listen(config.port, err => {
		if (err) { throw err; }

		console.log( 'Servidor corriendo en '+ config.host +':' + config.port );
	});
}

