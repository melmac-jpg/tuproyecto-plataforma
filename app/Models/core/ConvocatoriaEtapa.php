<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

class ConvocatoriaEtapa extends Model
{
	protected $table = 'core.convocatoria_etapa';

	public $incrementing = false;

	public $timestamps = false;

	protected $fillable = ['codigo_convocatoria_etapa', 'codigo_estado', 'codigo_convocatoria', 'codigo_etapa_proyecto'];

	public static function getStagePrograms($etapa, $codigo_eje) {
		$query = ConvocatoriaInstitucion::query();
		$query->select('convocatoria.nombre_convocatoria', 'convocatoria.imagen_convocatoria', 'convocatoria.descripcion_convocatoria','convocatoria.url_convocatoria');
		$query->join('core.convocatoria', 'convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria');
		$query->join('core.convocatoria_etapa', 'convocatoria_etapa.codigo_convocatoria', '=', 'convocatoria.codigo_convocatoria');
		$query->where('convocatoria_etapa.codigo_etapa_proyecto', '=', $etapa);
		$query->where('convocatoria.codigo_eje', '=', $codigo_eje);
		$query->where('convocatoria_institucion.codigo_institucion', '=', 69);
		return $query->get();
	}
}
