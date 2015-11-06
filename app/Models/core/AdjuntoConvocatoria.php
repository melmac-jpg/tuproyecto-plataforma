<?php

class AdjuntoConvocatoria extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.adjunto_convocatoria';

	public $timestamps = false;

	public $incrementing = false;

	public function adjunto()
    {
        return $this->hasOne('Adjunto','codigo_adjunto','codigo_adjunto');
    }
}
