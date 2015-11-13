<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Input;

class Tag extends Model {

    protected $table = 'core.tag';

    protected $primaryKey = 'codigo_tag';

	public $timestamps = false;

   	public static function getTag($tag)
   	{
		return Tag::where('texto_tag', '=', strtolower(trim($tag)))->first();
   	}

    public static function getTags()
    {
    	$query = Tag::query();
        $query->select('codigo_tag as id', 'texto_tag as value');
        if (Input::has("term")) {
            $query->where('texto_tag', 'like', '%'.Input::get("term").'%');
        }
        $query->orderby('texto_tag','asc');
    	return $query->get();
    }

    public static function setTags($tags)
    {
    	if($tags) {
    		$tags = explode(',', $tags);
    		foreach($tags as $item) {
				$tag = Tag::getTag($item);
				if(!$tag instanceof Tag) {
					$tag = new Tag();
					$tag->texto_tag = strtolower(trim($item));
					$tag->save();
				}
			}
   		}
    }
}
