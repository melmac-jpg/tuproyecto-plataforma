// file: resources/server/server.prod.js
// include dependencies
import fs from 'fs';
import https from 'https';
import config from '../assets/config/config.json';
const { getCredentialsContext } = require( getAssetsPath('js/helpers/node-utils', __dirname) );

let certs = {};

if(Array.isArray(config.certs)) {
    config.certs.forEach(cer => {
        let passCert = {
            key: cer.key,
            cert: cer.cert
        };
        if(cer.ca) { passCert.ca = cer.ca; }

        certs[cer.domain] = getCredentialsContext(passCert);
    });
}

export default async function (app) {
	// Secure options server
	const secureOpts = {
        SNICallback: (hostname, cb) => {
            const passCheck = config.certs.find(cer => cer.domain === hostname);

            if(!passCheck) {
                cb(new Error('domain not allowed'));
            }else {
                cb(null, certs[hostname]);
            }
        },
        // fallback / default domain
		key: fs.readFileSync('/usr/local/apache/ssl/redcoomeva/redcoomeva.key'),
		cert: fs.readFileSync('/usr/local/apache/ssl/redcoomeva/STAR_redcoomeva_com.crt')
	};

	// include dependencies
	const serverssl = https.Server(secureOpts, app);

	// get notifications application
	const notification = await ( await import(getAssetsPath('notify-realtime/notification', __dirname)) ).default(app);

	// use websokect with socket.io
    (await import('./io')).default(serverssl, notification.sessionStore);

	// Server ssl listening on port 8443
	serverssl.listen(config.port, err => {
		if (err) { throw err; }

		console.log( 'Servidor SSL corriendo en '+ config.host +':'+ serverssl.address().port );
	});
}
