<?php
App::uses('Distribuidor', 'Model');

class DistribuidorsController extends AppController {

	var $name = 'Distribuidors';

	public function beforeFilter()
    {
        parent::beforeFilter();
        $this->Auth->allow(array('por_estado','contacto','registrar_stat','por_marca','getByRegion','donde_comprar','por_pais','falsificacion','donde_reparar','api'));
    }

	function falsificacion(){
		if ($this->request->is('post')){
			$email = $this->request->data['Formulario']['email'];
			$telefono = $this->request->data['Formulario']['telefono'];
			$pais = $this->request->data['Formulario']['pais'];
			$mensaje = $this->request->data['Formulario']['mensaje'];



			$html =
				"<p>Email: ".$email."</p>".
				"<p>Teléfono: ".$telefono."</p>".
				"<p>País: ".$pais."</p>".
				"<p>Mensaje: ".$mensaje."</p>";

			$this->Email = new CakeEmail();
			$this->Email->config(
				array(
					'host' => 'mail.aigelbs.com',
					'port' => 587,
					'username' => 'formulario@densoautopartes.com.mx',
					'password' => 'Formulario.2019',
					'transport' => 'Smtp'
				)
			);
			$this->Email->emailFormat('html');
			$this->Email->from(array('contacto@densoautopartes.com.mx'=>'Formulario de Contacto Página Web'));
			switch($this->request->data['Formulario']['region']):
				case('mx'):
					//$this->Email->to('monica.guerrero@na.denso.com');
					$this->Email->to('cesari.pineda@gmail.com');
					break;
				case('co'):
					//$this->Email->to('victoria.weiss@na.denso.com');
					$this->Email->to('cesari.pineda@outlook.com');
					break;
			endswitch;
			$this->Email->bcc('cesar@aigel.com.mx');
			$this->Email->subject("Testimonio de Falsificación");
			$this->Email->send($html);
			$this->Session->setFlash('Gracias por tu testimonio. Estudiaremos el caso a fondo y ten la seguridad de que seguiremos trabajando en contra de la falsificación de productos.','default',array('class'=>'success'));
			$this->redirect(array('action'=>'falsificacion_producto','controller'=>'pages',$this->request->data['Formulario']['region']));
		}
	}

	function donde_reparar($region = null){
		$this->set('region',$region);
		$condiciones = array(
			'coordenadas !='=>0,
			'tipo_distribuidor'=>'Reparador',
		);
		if ($region != 'latam'){
			array_push($condiciones,array('Distribuidor.pais'=>$region));
		}
		$reparadores_raw = $this->Distribuidor->find('all',array('order'=>array('ciudad ASC','nombre ASC'),'conditions'=>$condiciones));
		$reparadores_array = array();
		foreach ($reparadores_raw as $tienda){
			/*$tienda_arr['DistribuidoresCertificado'] = array(
				'nombre'=>$tienda['Distribuidor']['nombre'],
				'direccion'=>$tienda['Distribuidor']['direccion'],
				'zona'=>$tienda['Distribuidor']['estado'],
				'ciudad'=>$tienda['Distribuidor']['ciudad'],
				'telefono'=>$tienda['Distribuidor']['telefono'],
				'coordenadas'=>$tienda['Distribuidor']['coordenadas'],
				'pais'=>$tienda['Distribuidor']['pais'],
			);*/

			$tienda_arr['DistribuidoresCertificado'] = array(
				'nombre'=>"",
				'direccion'=>$tienda['Distribuidor']['direccion'],
				'zona'=>$tienda['Distribuidor']['estado'],
				'ciudad'=>$tienda['Distribuidor']['ciudad'],
				'telefono'=>$tienda['Distribuidor']['telefono'],
				'coordenadas'=>$tienda['Distribuidor']['coordenadas'],
				'pais'=>$tienda['Distribuidor']['nombre'],
				'correo'=>$tienda['Distribuidor']['correo_electronico'],
				'web'=>$tienda['Distribuidor']['web'],
			);
			array_push($reparadores_array,$tienda_arr);
		}
		$this->set('reparadores',$reparadores_array);
	}

	function donde_comprar($region = null){

		//$this->layout = 'map';
		$distribuidores = $this->Distribuidor->find('all',array('order'=>'estado ASC','fields'=>array('DISTINCT(estado)'),'conditions'=>array('Distribuidor.pais'=>$region)));
		$this->set('distribuidores',$distribuidores);

		if ($region=='co'){
			$this->loadModel('DistribuidoresCertificado');
			$this->set('tiendas_certificadas',$this->DistribuidoresCertificado->find('all',array('order'=>array('ciudad ASC','nombre ASC'),'conditions'=>array('region'=>$region))));
		}else if ($region=='mx' || $region=='ve'){
			$tiendas = $this->Distribuidor->find('all',array('order'=>array('ciudad ASC','nombre ASC'),'conditions'=>array('coordenadas !='=>0,'tipo_distribuidor'=>'Mostrador','pais'=>$region)));
			$tiendas_array = array();
			foreach ($tiendas as $tienda){
				$tienda_arr['DistribuidoresCertificado'] = array(
					'nombre'=>$tienda['Distribuidor']['nombre'],
					'direccion'=>$tienda['Distribuidor']['direccion'],
					'zona'=>$tienda['Distribuidor']['estado'],
					'ciudad'=>$tienda['Distribuidor']['ciudad'],
					'telefono'=>$tienda['Distribuidor']['telefono'],
					'coordenadas'=>$tienda['Distribuidor']['coordenadas']
				);
				array_push($tiendas_array,$tienda_arr);
			}
			$this->set('tiendas_certificadas',$tiendas_array);
		}


		switch ($region){
			case "car":
				$condiciones = array('Distribuidor.pais IN ("ag","ja","bs","sr","gy","ht","bb","do","tt")');
				$order=array('Distribuidor.pais ASC');
				break;
			case "cam":
				$condiciones = array('Distribuidor.pais IN ("sv","bz","cr","gt","hn","ni","pa")');
				$order=array('Distribuidor.pais ASC');
				break;
			case "mx":
				$condiciones = array('Distribuidor.tipo_distribuidor'=>'Mayorista','Distribuidor.pais'=>'mx','Distribuidor.coordenadas !='=>0);
				$order=array('Distribuidor.pais ASC');
				break;
			case "ve":
				$condiciones = array('Distribuidor.tipo_distribuidor'=>'Mayorista','Distribuidor.pais'=>'ve','Distribuidor.coordenadas IS NOT NULL');
				$order=array('Distribuidor.pais ASC');
				break;
			default:
				$condiciones = array('Distribuidor.pais'=>$region);
				$order = array('Distribuidor.nombre ASC');
				break;
		}
		$distribuidores_marca = $this->Distribuidor->find('all',array('order'=>$order,'fields'=>array('DISTINCT(nombre)','pais','coordenadas','direccion','ciudad','telefono'),'conditions'=>$condiciones));
		$this->set('distribuidores_marca',$distribuidores_marca);
		$this->set('region',$region);

	}

	function por_estado($estado = null, $region = null) {
	    $this->set('distribuidores',$this->Distribuidor->find('all',array('order'=>'nombre ASC','conditions'=>array('estado'=>$estado,'pais'=>$region))));
	    $this->set('estado',$estado);
		$this->set('region',$region);
	}

	function por_marca($nombre = null,$region = null) {
		if ($region == 'car' || $region == 'cam'){
			$this->set('distribuidores',$this->Distribuidor->find('all',array('order'=>'nombre ASC','group'=>'nombre','conditions'=>array('nombre LIKE "%'.$nombre.'%"'))));
		}else{
			$this->set('distribuidores',$this->Distribuidor->find('all',array('order'=>'nombre ASC','group'=>'nombre','conditions'=>array('nombre LIKE "%'.$nombre.'%"','pais'=>$region))));
		}
		$this->set('region',$region);
		$this->set('nombre',$nombre);
	}

        function edit($id=null){
            if ($this->request->is('post')) {
                if($this->Distribuidor->save($this->request->data)){
                    $this->redirect(array('action' => 'por_estado',$this->request->data['Distribuidor']['estado']));
                }
            }else{
                $this->set('distribuidor',$this->Distribuidor->read(null,$id));
            }
        }

	function contacto(){
	    if ($this->request->is('post')) {
                $nombre = $this->request->data['Distribuidor']['nombre'];
                $telefono = $this->request->data['Distribuidor']['telefono'];
                $email = $this->request->data['Distribuidor']['email'];
                $mensaje = $this->request->data['Distribuidor']['mensaje'];
                $estado = $this->request->data['Distribuidor']['estado'];
				$ciudad = isset($this->request->data['Distribuidor']['ciudad']) ? $this->request->data['Distribuidor']['ciudad'] : "";

                $this->Distribuidor->query("INSERT INTO leads VALUES(0,'".$nombre."','".$email."','".$telefono."','".$mensaje."',NOW(),'".$this->request->data['Distribuidor']['region']."')");

	        $html =
	   	        "<p>Nombre: ".$nombre."</p>".
	   	        "<p>Email: ".$email."</p>".
	   	        "<p>Teléfono: ".$telefono."</p>".
                "<p>Estado: ".$estado."</p>".
				"<p>Ciudad: ".$ciudad."</p>".
	   	        "<p>Mensaje: ".$mensaje."</p>";

	            $this->Email = new CakeEmail();
	   	        $this->Email->config(
					   array(
							'host' => 'mail.aigelbs.com',
							'port' => 587,
							'username' => 'formulario@densoautopartes.com.mx',
							'password' => 'Formulario.2019',
							'transport' => 'Smtp'
						)
	   	            );
	   	        $this->Email->emailFormat('html');
	   	        $this->Email->from(array('contacto@densoautopartes.com.mx'=>'Formulario de Contacto Página Web'));
				switch($this->request->data['Distribuidor']['region']):
					case('mx'):
						$this->Email->to('deifilia.pavon@na.denso.com');
						//$this->Email->to('cesari.pineda@gmail.com');
					break;
					case('co'):
						$this->Email->to('victoria.weiss@na.denso.com');
						//$this->Email->to('cesari.pineda@outlook.com');
					break;
				endswitch;
                $this->Email->bcc('cesar@aigel.com.mx');
	   	        $this->Email->subject($this->request->data['Distribuidor']['titulo']);
	   	        $this->Email->send($html);
	   	        $this->Session->setFlash('Gracias por ponerte en contacto con nosotros. Te contactaremos pronto.','default',array('class'=>'success'));
	   	        $this->redirect(array('action'=>'contacto','controller'=>'distribuidors',$this->request->data['Distribuidor']['region']));
	    }
	}

	public function registrar_stat($id_dist = null, $accion = null){
		$this->Distribuidor->Behaviors->load('Containable');
		$distribuidor = $this->Distribuidor->find(
			'first',
			array(
				'fields'=>array(
					'id','correo_electronico','telefono','web'
				),
				'contain'=>false,
				'conditions'=>array(
					'Distribuidor.id'=>$id_dist
				)
			)
		);
		$tipos = array(1=>'Teléfono',2=>'Web',3=>'Email');
		$fecha=date('Y-m-d H:i:s');
		$ip=$_SERVER['REMOTE_ADDR'];
		$tipo_clic=$tipos[$accion];

		$this->Distribuidor->query("INSERT INTO distribuidors_stats VALUES (0,$id_dist,'".$fecha."','".$ip."','".$tipo_clic."')");

		switch($accion):
			case(1)://Telefono
				$this->redirect('tel:'.$distribuidor['Distribuidor']['telefono']);
			break;
			case(2)://Web
				$this->redirect($distribuidor['Distribuidor']['web']);
			break;
			case(3)://Correo Electronico
				$this->redirect('mailto:'.$distribuidor['Distribuidor']['correo_electronico']);
			break;
		endswitch;

	}

	public function getByRegion(){
		$this->loadModel('Cuenta');
		$cuentas = $this->Cuenta->find(
			'list',
			array(
				'conditions'=>array(
					'Cuenta.region'=>$this->request->data['region']
					//'Cuenta.region'=>'mx'
				),
				'order'=>array(
					'Cuenta.nombre'
				),
				'fields'=>array(
					'Cuenta.id','Cuenta.nombre'
				)
			)
		);
		header('Content-Type: application/json');
		sort($cuentas);
		echo json_encode($cuentas);
		exit();

	}

	public function por_pais($pais = null, $region = null) {
		$this->set('distribuidores',$this->Distribuidor->find('all',array('order'=>'nombre ASC','conditions'=>array('pais'=>$pais,))));
		$this->set('pais',$pais);
		$this->set('region',$region);
	}

	/**
	 * Endpoint API de solo lectura para consulta de Distribuidores desde Google Sheets.
	 *
	 * Autenticación:
	 *  - Header `X-API-Key: <token>`
	 *  - Header `Authorization: Bearer <token>`
	 *  - Query param `?token=<token>` (compatible con `=IMPORTDATA()` en Google Sheets)
	 *
	 * Parámetros opcionales de consulta (GET):
	 *  - format: `json` (por defecto) o `csv` (también vía `/api/distribuidores.csv`)
	 *  - pais: código TLD (ej. `MX`) o nombre del país (ej. `México`)
	 *  - tipo_distribuidor: filtro exacto por tipo de distribuidor
	 *  - estado: filtro exacto por estado
	 *  - ciudad: filtro exacto por ciudad
	 *
	 * La única columna transformada es `pais` (de código TLD a nombre completo).
	 */
	public function api() {
		$this->autoRender = false;
		$this->layout = false;

		if ($this->request->is('options')) {
			$this->response->statusCode(204);
			return $this->response;
		}

		if (!$this->request->is('get') && !$this->request->is('head')) {
			$this->response->header('Allow', 'GET, HEAD, OPTIONS');
			return $this->_respuestaJsonError(405, 'Método no permitido. Utiliza GET.');
		}

		$tokenEsperado = (string)Configure::read('Api.distribuidores_token');
		if ($tokenEsperado === '' || $tokenEsperado === 'REEMPLAZAR_CON_TOKEN_SECRETO') {
			return $this->_respuestaJsonError(503, 'Token de API no configurado en el servidor.');
		}

		if (!$this->_validarTokenApi($tokenEsperado)) {
			return $this->_respuestaJsonError(401, 'Token de acceso inválido o faltante.');
		}

		$formatoParam = $this->request->query('format');
		if ($formatoParam !== null && $formatoParam !== '') {
			$formato = strtolower(trim((string)$formatoParam));
		} elseif (!empty($this->request->params['ext'])) {
			$formato = strtolower(trim((string)$this->request->params['ext']));
		} else {
			$formato = 'json';
		}

		if ($formato !== 'json' && $formato !== 'csv') {
			return $this->_respuestaJsonError(400, 'Formato no soportado. Utiliza json o csv.');
		}

		$conditions = array();

		$paisFiltro = $this->request->query('pais');
		if ($paisFiltro !== null && trim((string)$paisFiltro) !== '') {
			$codigosPais = Distribuidor::resolverCodigosPais($paisFiltro);
			if (count($codigosPais) === 1) {
				$conditions['Distribuidor.pais'] = $codigosPais[0];
			} elseif (count($codigosPais) > 1) {
				$conditions['Distribuidor.pais'] = $codigosPais;
			}
		}

		$tipoFiltro = $this->request->query('tipo_distribuidor');
		if ($tipoFiltro !== null && trim((string)$tipoFiltro) !== '') {
			$conditions['Distribuidor.tipo_distribuidor'] = trim((string)$tipoFiltro);
		}

		$estadoFiltro = $this->request->query('estado');
		if ($estadoFiltro !== null && trim((string)$estadoFiltro) !== '') {
			$conditions['Distribuidor.estado'] = trim((string)$estadoFiltro);
		}

		$ciudadFiltro = $this->request->query('ciudad');
		if ($ciudadFiltro !== null && trim((string)$ciudadFiltro) !== '') {
			$conditions['Distribuidor.ciudad'] = trim((string)$ciudadFiltro);
		}

		$registros = $this->Distribuidor->find('all', array(
			'recursive' => -1,
			'conditions' => $conditions,
			'order' => array(
				'Distribuidor.pais ASC',
				'Distribuidor.estado ASC',
				'Distribuidor.ciudad ASC',
				'Distribuidor.nombre ASC'
			)
		));

		$distribuidores = array();
		foreach ($registros as $fila) {
			if (!isset($fila['Distribuidor']) || !is_array($fila['Distribuidor'])) {
				continue;
			}
			$item = array();
			foreach ($fila['Distribuidor'] as $campo => $valor) {
				$valorUtf8 = $this->_asegurarUtf8($valor);
				if ($campo === 'pais') {
					$item[$campo] = Distribuidor::getNombrePais($valorUtf8);
				} else {
					$item[$campo] = $valorUtf8;
				}
			}
			$distribuidores[] = $item;
		}

		$this->response->header('Cache-Control', 'no-store, no-cache, must-revalidate');

		if ($formato === 'csv') {
			$columnas = !empty($distribuidores)
				? array_keys($distribuidores[0])
				: array_keys((array)$this->Distribuidor->schema());

			$this->response->type('csv');
			$this->response->charset('UTF-8');
			$this->response->header('Content-Disposition', 'inline; filename="distribuidores.csv"');
			$this->response->body($this->_generarCsv($distribuidores, $columnas));
			return $this->response;
		}

		$flags = 0;
		if (defined('JSON_UNESCAPED_UNICODE')) {
			$flags |= JSON_UNESCAPED_UNICODE;
		}
		if (defined('JSON_UNESCAPED_SLASHES')) {
			$flags |= JSON_UNESCAPED_SLASHES;
		}

		$this->response->type('json');
		$this->response->charset('UTF-8');
		$this->response->body(json_encode(array(
			'total' => count($distribuidores),
			'data' => $distribuidores
		), $flags));
		return $this->response;
	}

	/**
	 * Valida el API token desde headers (X-API-Key, Authorization: Bearer) o query (?token=).
	 *
	 * @param string $tokenEsperado Token configurado en el servidor.
	 * @return bool
	 */
	protected function _validarTokenApi($tokenEsperado) {
		$tokenRecibido = $this->request->header('X-API-Key');

		if (empty($tokenRecibido)) {
			$authHeader = $this->request->header('Authorization');
			if (empty($authHeader) && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
				$authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
			}
			if (!empty($authHeader) && preg_match('/^Bearer\s+(.+)$/i', trim((string)$authHeader), $matches)) {
				$tokenRecibido = trim($matches[1]);
			}
		}

		if (empty($tokenRecibido)) {
			$tokenRecibido = $this->request->query('token');
		}

		if (!is_string($tokenRecibido) || $tokenRecibido === '') {
			return false;
		}

		return $this->_compararConstante($tokenEsperado, $tokenRecibido);
	}

	/**
	 * Comparación de cadenas en tiempo constante compatible con PHP 5.3+.
	 *
	 * @param string $conocido Valor esperado.
	 * @param string $usuario Valor enviado por el cliente.
	 * @return bool
	 */
	protected function _compararConstante($conocido, $usuario) {
		if (function_exists('hash_equals')) {
			return hash_equals($conocido, $usuario);
		}
		if (strlen($conocido) !== strlen($usuario)) {
			return false;
		}
		$res = 0;
		$len = strlen($conocido);
		for ($i = 0; $i < $len; $i++) {
			$res |= ord($conocido[$i]) ^ ord($usuario[$i]);
		}
		return $res === 0;
	}

	/**
	 * Garantiza UTF-8 válido y repara secuencias con doble codificación UTF-8
	 * (mojibake típico de columnas latin1 leídas en utf8, ej. "CÃ³rdoba" -> "Córdoba").
	 * Compatible con PHP 5.3 hasta PHP 8.3+ (sin usar utf8_encode/utf8_decode deprecados).
	 *
	 * @param mixed $valor Valor proveniente de la base de datos.
	 * @return mixed
	 */
	protected function _asegurarUtf8($valor) {
		if (!is_string($valor) || $valor === '') {
			return $valor;
		}

		// 1. Si la cadena no es UTF-8 válido, convertir desde Windows-1252 / ISO-8859-1 a UTF-8
		if (function_exists('mb_check_encoding') && !mb_check_encoding($valor, 'UTF-8')) {
			if (function_exists('mb_convert_encoding')) {
				$valor = mb_convert_encoding($valor, 'UTF-8', 'Windows-1252');
			}
		}

		// 2. Reparar secuencias de doble codificación UTF-8 (Latin-1 y Windows-1252)
		//    sin alterar caracteres UTF-8 que ya son válidos dentro de la misma cadena.
		if (strpos($valor, "\xC3\x83") !== false || strpos($valor, "\xC3\x82") !== false || strpos($valor, "\xC3\xA2") !== false) {
			// A) Secuencias Latin-1 (ej. CÃ³rdoba -> Córdoba, BujÃ­as -> Bujías, ItagÃ¼Ã­ -> Itagüí)
			$reparado = preg_replace_callback(
				'/(?:\xC3[\x82\x83]\xC2[\x80-\xBF])+/',
				array($this, '_decodificarMojibakeLatin1'),
				$valor
			);
			if ($reparado !== null) {
				$valor = $reparado;
			}

			// B) Secuencias Windows-1252 comunes (mayúsculas acentuadas y signos tipográficos)
			$mapaCp1252 = array(
				"\xC3\x83\xE2\x80\xB0"             => "\xC3\x89",     // Ã‰ -> É
				"\xC3\x83\xE2\x80\x9C"             => "\xC3\x93",     // Ã“ -> Ó
				"\xC3\x83\xC5\xA1"                 => "\xC3\x9A",     // Ãš -> Ú
				"\xC3\x83\xE2\x80\x98"             => "\xC3\x91",     // Ã‘ -> Ñ
				"\xC3\x83\xC5\x93"                 => "\xC3\x9C",     // Ãœ -> Ü
				"\xC3\xA2\xE2\x82\xAC\xE2\x80\x9C" => "\xE2\x80\x93", // â€“ -> –
				"\xC3\xA2\xE2\x82\xAC\xE2\x80\x9D" => "\xE2\x80\x94", // â€” -> —
				"\xC3\xA2\xE2\x82\xAC\xCB\x9C"     => "\xE2\x80\x98", // â€˜ -> ‘
				"\xC3\xA2\xE2\x82\xAC\xE2\x84\xA2" => "\xE2\x80\x99", // â€™ -> ’
				"\xC3\xA2\xE2\x82\xAC\xC5\x93"     => "\xE2\x80\x9C", // â€œ -> “
				"\xC3\xA2\xE2\x82\xAC\xC2\x9D"     => "\xE2\x80\x9D", // â€ -> ”
				"\xC3\xA2\xE2\x82\xAC\xC2\xA2"     => "\xE2\x80\xA2", // â€¢ -> •
				"\xC3\xA2\xE2\x82\xAC\xC2\xA6"     => "\xE2\x80\xA6", // â€¦ -> …
			);
			$valor = strtr($valor, $mapaCp1252);
		}

		return $valor;
	}

	/**
	 * Decodifica un segmento con doble codificación UTF-8/Latin-1 si el resultado es UTF-8 válido.
	 *
	 * @param array $matches Coincidencia de preg_replace_callback.
	 * @return string
	 */
	protected function _decodificarMojibakeLatin1($matches) {
		$segmento = $matches[0];
		if (!function_exists('mb_convert_encoding') || !function_exists('mb_check_encoding')) {
			return $segmento;
		}
		$decodificado = mb_convert_encoding($segmento, 'ISO-8859-1', 'UTF-8');
		if (mb_check_encoding($decodificado, 'UTF-8')) {
			return $decodificado;
		}
		return $segmento;
	}

	/**
	 * Genera un documento CSV compatible con =IMPORTDATA() de Google Sheets.
	 *
	 * @param array $registros Filas planas de distribuidores.
	 * @param array $columnas Nombres de columnas para el encabezado.
	 * @return string
	 */
	protected function _generarCsv($registros, $columnas) {
		$stream = fopen('php://temp', 'r+');
		if (!empty($columnas)) {
			fputcsv($stream, $columnas);
		}
		foreach ($registros as $fila) {
			$linea = array();
			foreach ($columnas as $col) {
				$linea[] = isset($fila[$col]) ? $fila[$col] : '';
			}
			fputcsv($stream, $linea);
		}
		rewind($stream);
		$csv = stream_get_contents($stream);
		fclose($stream);
		return $csv;
	}

	/**
	 * Construye una respuesta de error JSON con código HTTP adecuado.
	 *
	 * @param int $status Código HTTP.
	 * @param string $mensaje Mensaje de error.
	 * @return CakeResponse
	 */
	protected function _respuestaJsonError($status, $mensaje) {
		$flags = defined('JSON_UNESCAPED_UNICODE') ? JSON_UNESCAPED_UNICODE : 0;
		$this->response->statusCode($status);
		$this->response->type('json');
		$this->response->charset('UTF-8');
		$this->response->body(json_encode(array('error' => $mensaje), $flags));
		return $this->response;
	}
}
?>
