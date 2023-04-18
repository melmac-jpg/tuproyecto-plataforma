<html>
	<head>
		<style>
			/** Define the margins of your page **/
			@page {
				margin: 100px 50px 100px 50px;
			}
			header {
				position: fixed;
				top: -60px;
				left: 0px;
				right: 0px;
				height: 50px;

				/** Extra personal styles **/
				background-color: #ffffff;
				color: white;
				text-align: center;
				line-height: 35px;
			}
			footer {
				position: fixed;
				bottom: -60px;
				left: 0px;
				right: 0px;
				height: 50px;

				/** Extra personal styles **/
				font-family: Arial, Helvetica, sans-serif;
				font-size: 9px;
				background-color: #ffffff;
				color: black;
				text-align: right;
				line-height: 35px;
			}
			table, th, td {
				border: 1px solid rgb(184, 178, 178);
				border-collapse: collapse;
				font-family: Arial, Helvetica, sans-serif;
				font-size: 12px;
				width: 100%;
			}
			th {
				text-align: left;
				padding: 2.5px;
			}
			td {
				background-color: #d9d9d9;
				color: black;
				padding: 2.5px;
				font-size: 10px;
			}
			h5 {
				font-family: Arial, Helvetica, sans-serif;
				font-size: 12px;
			}
			h5 .title {
				margin-top: 25px;
				text-align: center;
			}
			h6 {
				font-family: Arial, Helvetica, sans-serif;
				font-size: 12px;
				margin: 10px 0 0 0;
			}
			.padding h6 {
				padding: 3px;
			}
			ul {
				list-style: none;
				padding: 0;
				margin: 0;
			}
			li {
				padding-left: 16px;
				color: black;
				font-family: Arial, Helvetica, sans-serif;
				font-size: 11px;
			}
			li::before {
				content: "•";
				padding-right: 8px;
				color: black;
			}
			li .justify{
				text-align: justify;
			}
			.content-info {
				padding: 0 5px 0 27px;
				/*position: relative;*/
			}
			.bg-blue {
				background: rgb(39, 167, 221);
				color: white;
			}
			.bg-red {
				background: rgb(209, 48, 47);
				color: white;
			}
			.bg-green {
				background: rgb(146, 184, 69);
				color: white;
			}
			.bg-yellow {
				background: rgb(255, 205, 63);
				color: white;
			}
			.sub-title {
				text-align: center;
				/*border: 1px solid rgb(184, 178, 178);*/
			}
			.scoring-1 {
				margin: 0;
				padding: 0;
				height: 230px;
				width: 320px;
				box-sizing: border-box;
				text-align: center;
			}
			.scoring-2 {
				margin: 0;
				padding: 0;
				height: 230px;
				width: 320px;
				box-sizing: border-box;
				text-align: center;
			}
			.scoring-3 {
				margin: 0;
				padding: 0;
				height: 230px;
				width: 320px;
				box-sizing: border-box;
				text-align: center;
			}
			.scoring-4 {
				margin: 0;
				padding: 0;
				height: 220px;
				width: 320px;
				box-sizing: border-box;
				text-align: center;
			}
			.id-table {
				background: white;
				text-align: center;
			}
			.description-table {
				background: white;
			}
			.scoring-table {
				text-align: center;
			}
			.container-product {
				display: flex;
				justify-content: center;
				margin-top: 200px;
				border: 1px solid rgb(184, 178, 178);
			}
			.container-service {
				display: flex;
				justify-content: center;
				margin-top: 600px;
				border: 1px solid rgb(184, 178, 178);
			}
			.item {
				margin: 0;
				padding: 0;
				text-align: center;
				/*align-self: center;*/
				box-sizing: border-box;
			}
			.average {
				background: white;
				text-align: center;
			}
			.average-total {
				background: rgb(99, 111, 161);
				color: white;
			}
			.margin-top-product {
				margin-top: 200px
			}
			.margin-top-service {
				margin-top: 500px
			}
		</style>
	</head>

	<body>
		<header>
			<img src="@php echo $_logo @endphp"
				alt="Encabezado"  width="176px" height="83px">
		</header>
		<footer>
			Copyright © @php echo date("d-m-Y") @endphp
		</footer>
		<main>
			<h5 class="title">
				@php echo $_title_diagnosis @endphp
			</h5>
			<table>
				<tr>
					<th>Fecha: @php echo date("d-m-Y") @endphp</th>
					{{--  <td> {{ $name_entity }} </td>  --}}
				</tr>
			</table>
			<div>
				@include('emails.diagnosis.rutanpdf.datosbasicos')
			</div>
			<br>
		</main>
	</body>
</html>