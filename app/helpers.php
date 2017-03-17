<?php

function transtp($keyname)
{
	$localKey = sprintf('%s.%s', App\RegistroSesion::getInstitutionSlug(), $keyname);
	$value = trans($localKey);
	if($value != $localKey) {
		return $value;
	}

	return trans(sprintf('tuproyecto.%s', $keyname));
}
