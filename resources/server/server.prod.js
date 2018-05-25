// file: resources/server/server.prod.js
// include dependencies
import fs from 'fs';
import https from 'https';
import config from '../assets/config/config.json';

export default async function (app) {
	// Secure options server
	const credentials = {
		key: fs.readFileSync('/usr/local/apache/ssl/redcoomeva/redcoomeva.key'),
		cert: fs.readFileSync('/usr/local/apache/ssl/redcoomeva/STAR_redcoomeva_com.crt')
	};

	// include dependencies
	const serverssl = https.Server(credentials, app);

	// get notifications application
	const notification = await ( await import(getAssetsPath('notify-realtime/notification', __dirname)) ).default(app);

	// use websokect with socket.io
    (await import('./io')).default(serverssl, notification.sessionStore);

	// Server ssl listening on port 8443
	serverssl.listen(config.port, err => {
		if (err) throw err;

		console.log( 'Servidor SSL corriendo en '+ config.host +':'+ config.port );
	});
}
