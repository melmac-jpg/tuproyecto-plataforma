<?php

class MQInstitucion extends Eloquent {

    protected $connection = 'mysql';
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'INSTITUCIONES';

   	protected $primaryKey = 'id';

    public static function getInstitution($institution) {
    	switch ($institution) :
		    case '1': return 10;
	       	case '2': return 19;
	       	case '3': return 1;
	       	case '4': return 2;
	       	case '5': return 3;
	       	case '6': return 4;
	       	case '7': return 5;
	       	case '8': return 6;
	       	case '9': return 7;	       	
	       	case '10': return 12;
	       	case '11': return 13;
	       	case '12': return 15;
	       	case '13': return 17;
	       	case '14': return 18;	       	
	       	case '15': return 20;
	       	case '16': return 21;
	       	case '17': return 22;
	       	case '18': return 23;
	       	case '19': return 24;
	       	case '20': return 26;
	       	case '21': return 30;
		  	case '22': return 31;
		  	case '23': return 29;
		  	case '24': return 28;
		  	//case '25': return 28;
		  	//case '26': return 28;
		  	//case '27': return 20;
		  	//case '28': return 28;
		  	//case '29': return 28;
		  	//case '30': return 28;
		  	//case '31': return 28;
		  	//case '32': return 28;
		  	//case '33': return 28;
		  	//case '34': return 28;
		  	//case '35': return 28;
		  	//case '36': return 28;
		  	//case '37': return 28;
		  	//case '38': return 28;		  	
		  	case '39': return 40;
			default: return 10;
		endswitch;
    }
}
