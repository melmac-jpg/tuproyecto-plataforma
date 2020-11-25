@extends('emails.layout')

@section('content')
	<p>
		<p style="text-align:center">
			{!! transtp('mentoring.emails.evaluation.mentor.bodyMentorEvaluation', [ 'mentor' => $_mentor ]) !!}
		</p>
		<p style="text-align:center">
            <b> {{ $_commentary }} - {{ $_type_commentary }} </b>
		</p>
	</p>
@stop
