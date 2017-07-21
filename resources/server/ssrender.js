// dependencies require
const http = require('http'),
	  url = require('url'),
	  next = require('next'),
	  config = require( getAssetsPath('config/config') ),
	  dev = process.env.NODE_ENV !== 'production',
	  ssr = next({ dev, dir: `.${config.assetsPath}/js` }),
	  handleRequest = ssr.getRequestHandler();

//The url we want is `localhost:80/`
var options = {
  host: 'localhost',
  path: '/plataforma/public/',
  //since we are listening on a custom port, we need to specify it by hand
  port: '80',
  //This is what changes the request to a POST request
  method: 'GET'
  // headers: {
  //   'Content-Type': 'application/x-www-form-urlencoded',
  //   'Content-Length': Buffer.byteLength(postData)
  // }
};

module.exports = function (server, app) {
	ssr.prepare()
	.then(() => {

		app.post('*', (req, res) => {
			return handleRequest(req, res);
		});
	});



	//
	// triying make a request to domain external
	//
	// ssr.prepare()
	// .then(() => {
	// 	var res,
	// 		req;

	// 	req = http.request(options, function (response) {
	// 		// var parsedUrl = url.parse(req.url, true);
	// 		res = response;
	// 		// console.log( response );
	// 		// console.log(`STATUS: ${response.statusCode}`);
	//   // 		console.log(`HEADERS: ${JSON.stringify(response.headers)}`);

	// 		var str = ''
	// 		response.on('data', function (chunk) {
	// 			str += chunk;
	// 		});

	// 		response.on('end', function () {
	// 			// console.log(str);
	// 		});

	// 		console.log( req, response );

	// 		handleRequest(req, res, parsedUrl);
	// 	});

	// 	req.end();
	// });
}
