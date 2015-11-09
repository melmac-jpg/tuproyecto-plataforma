<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Aws\S3\S3Client;

class Adjunto extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.adjunto';

   	protected $primaryKey = 'codigo_adjunto';

   	public $timestamps = false;

	/**
	* Upload resource to S3.
	*
	* @param  file  $file
	* @return Response
	*/
	public static function upload($file_path, $file_name, $type)
	{
		if($file_path && $type) {
			try {
				$s3 = S3Client::factory([
				    'region' => Config::get('amazon.region'),
				    'key' => Config::get('amazon.key'),
				    'secret' => Config::get('amazon.secret')
				]);

				// Dynamic bucket
				$bucket = Config::get('amazon.bucket');
				if($type == 'image') {
					$bucket .= '/images';
				}elseif ($type == 'document') {
					$bucket .= '/documents';
				}else{
					throw new Exception('Undefine type for bucket.');
				}
				$bucket .= '/'.date('Y').'/'.date('m');

				$folder = $bucket.'/';
				if(!$s3->doesBucketExist($folder)) {
				    $s3->createBucket(['Bucket' => $folder]);
				}

				// Upload file to S3
				$result = $s3->putObject([
			        'Bucket' =>  $bucket,
			        'Key'    =>  $file_name,
			        'Body'   =>  fopen($file_path, 'rb'),
			        'ACL'    => 'public-read'
			    ]);

   				$response = new stdClass();
				$response->success = true;
				$response->file_path = sprintf('http://%s/%s', $bucket, $file_name);
				return $response;
			} catch (S3Exception $e) {
				throw new Exception('There was an error uploading the file to S3');
			} catch (Exception $e) {
				throw new Exception($e->getMessage());
			}
		}
		throw new Exception('file is undefined');
	}
}
