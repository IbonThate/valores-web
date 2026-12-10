<?php
/**
 * Textos reales del centro (Centro San Luis, Nuestros valores, Proyectos y actividades).
 * Se usan al cargar el contenido de ejemplo. Lo que no está aquí (euskera e inglés de la mayoría de páginas)
 * se rellena con lorem ipsum hasta que haya traducción.
 */
defined( 'ABSPATH' ) || exit;

function v4c_p( $t ) { return "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->\n"; }
function v4c_h( $t, $level = 2, $anchor = '' ) {
	$attr = array();
	if ( 2 !== $level ) { $attr['level'] = $level; }
	if ( $anchor ) { $attr['anchor'] = $anchor; }
	$json = $attr ? ' ' . wp_json_encode( $attr ) : '';
	$id   = $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';
	return "<!-- wp:heading$json -->\n<h$level class=\"wp-block-heading\"$id>$t</h$level>\n<!-- /wp:heading -->\n";
}
/** Lista; un elemento puede ser array( 'texto', array( subelementos ) ). */
function v4c_ul( array $items ) {
	$li = '';
	foreach ( $items as $it ) {
		$inner = is_array( $it ) ? $it[0] . v4c_ul( $it[1] ) : $it;
		$li   .= "<!-- wp:list-item -->\n<li>$inner</li>\n<!-- /wp:list-item -->\n";
	}
	return "<!-- wp:list -->\n<ul class=\"wp-block-list\">\n$li</ul>\n<!-- /wp:list -->\n";
}
function v4c_fig( $img ) {
	return '<!-- wp:image {"id":' . $img . ',"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="' . esc_url( wp_get_attachment_image_url( $img, 'large' ) ) . '" alt="Imagen de ejemplo" class="wp-image-' . $img . '"/></figure><!-- /wp:image -->' . "\n";
}

/** Contenido de una página, o null si no hay texto real en ese idioma. */
function v4c_content( $key, $lang, $img = 0 ) {
	$b = v4c_blocks( $key, $lang );
	if ( ! $b ) { return null; }
	if ( $img ) { array_splice( $b, 1, 0, array( v4c_fig( $img ) ) ); }
	return implode( '', $b );
}

function v4c_excerpt( $key, $lang ) {
	if ( 'es' !== $lang ) { return ''; }
	$m = array(
		'valores'       => 'La ética y la responsabilidad son el eje transversal de cada una de nuestras asignaturas, con una Comisión de Valores que impulsa talleres y proyectos de aprendizaje-servicio.',
		'proyectos'     => 'Semana de bienestar emocional, Creando vínculos en 3D, Igualdad, talleres y formación, y días internacionales.',
		'accesibilidad' => 'Nuestro compromiso comienza con la eliminación de barreras: instalaciones totalmente accesibles y una web diseñada para que toda la comunidad pueda navegar y aprender sin limitaciones.',
		'excelencia'    => 'No solo formamos profesionales; formamos ciudadanos, con formación técnica sólida, proyectos de innovación y espíritu crítico a través del modelo Ethazi.',
		'orientacion'   => 'En el Centro San Luis, nadie camina solo: atención a la diversidad, seguridad y bienestar, apoyo individualizado y orientación laboral.',
	);
	return $m[ $key ] ?? '';
}

/** Descripción de cada valor (Nuestros valores / Gure balioak). */
function v4c_valor( $key, $lang ) {
	$t = array(
		'es' => array(
			'inclusion'        => 'Diseñar retos que promuevan la inclusión, visibilicen la discriminación que sufren mujeres, personas racializadas o con discapacidad, y soliciten al alumnado una ‘solución inclusiva’. Usar lenguaje e imágenes inclusivos en todos los retos.',
			'solidaridad'      => 'Crear retos con acciones concretas que beneficien a la comunidad mediante servicios solidarios a colectivos vulnerables. Involucrar a ONG’s, bancos de alimentos u otras organizaciones y promover la reflexión sobre las causas de las desigualdades.',
			'iniciativa'       => 'Diseñar retos que desafíen al alumnado a identificar problemas sociales o ambientales en su entorno y a proponer soluciones creativas, fomentando su capacidad para tomar decisiones y su compromiso con la sociedad.',
			'interdependencia' => 'Incluir momentos de reflexión para evidenciar que el éxito de cada persona depende del éxito colectivo. Diseñar retos que muestren la ecodependencia y el impacto de nuestras acciones en el medio ambiente, fomentando soluciones sostenibles.',
		),
		'eu' => array(
			'inclusion'        => 'Inklusioa sustatuko duten erronkak diseinatzea, emakumeek, pertsona arrazializatuek edo desgaituek jasaten duten diskriminazioa ikusaraztea eta ikasleei ‘irtenbide inklusiboa’ eskatzea. Hizkuntza eta irudi inklusiboak erabiltzea erronka guztietan.',
			'solidaridad'      => 'Erronkak sortzea komunitateari mesede egingo dioten ekintza zehatzekin, kolektibo ahulei zuzendutako zerbitzu solidarioen bidez. GKEak, elikagai-bankuak edo beste erakunde batzuk inplikatzea eta desberdintasunen arrazoiei buruzko hausnarketa sustatzea.',
			'iniciativa'       => 'Ikasleei beren ingurunean gizarte edo ingurumen arazoak identifikatzeko eta sormenezko irtenbideak proposatzeko erronka egingo dieten erronkak diseinatzea, erabakiak hartzeko gaitasuna eta gizartearekiko konpromisoa sustatuz.',
			'interdependencia' => 'Gogoeta-uneak sartzea, pertsona bakoitzaren arrakasta arrakasta kolektiboaren mende dagoela agerian uzteko. Ekomendekotasuna eta gure ekintzek ingurumenean duten eragina erakusten duten erronkak diseinatzea, irtenbide iraunkorrak sustatuz.',
		),
	);
	return $t[ $lang ][ $key ] ?? '';
}

function v4c_blocks( $key, $lang ) {
	if ( 'es' !== $lang ) { return null; }
	switch ( $key ) {

		case 'home':
			return array( v4c_p( 'En el <strong>Centro San Luis</strong>, creemos que la educación es el motor del cambio social. Por eso, nuestro compromiso va más allá de las aulas: trabajamos cada día para construir una comunidad donde <strong>todas las personas</strong> tengan su lugar y las herramientas necesarias para alcanzar su máximo potencial.' ) );

		case 'accesibilidad':
			return array(
				v4c_p( 'Nuestro compromiso comienza con la eliminación de barreras. El Centro San Luis dispone de instalaciones totalmente accesibles y una página web diseñada para garantizar que toda nuestra comunidad pueda navegar y aprender sin limitaciones, promoviendo una inclusión real y efectiva.' ),
				v4c_p( 'Entendemos que el aprendizaje debe ser universal. Por ello, nuestras instalaciones y plataformas digitales están diseñadas bajo criterios de <strong>accesibilidad total</strong>:' ),
				v4c_ul( array(
					'<strong>Instalaciones adaptadas:</strong> Contamos con <strong><em>plataformas de acceso para sillas de ruedas</em></strong> y garantizamos un <strong><em>espacio totalmente accesible en toda la primera planta</em></strong>, eliminando obstáculos para asegurar que cada rincón de nuestro centro pueda ser disfrutado por todos.',
					'<strong>Web inclusiva:</strong> queremos que todos los que visiten nuestro sitio web se sientan bienvenidos. Estamos trabajando para asegurarnos de que nuestros servicios digitales sean accesibles para todos, independientemente de la tecnología de asistencia utilizada (lectores de pantalla, teclados, etc.). Con el <strong><em>objetivo de que nuestra plataforma digital cumpla con los estándares actuales para garantizar que la información llegue a todos, sin importar las capacidades técnicas o funcionales.</em></strong>',
				) ),
			);

		case 'excelencia':
			return array(
				v4c_p( 'No solo formamos profesionales; formamos ciudadanos. Nuestro modelo educativo se basa en:' ),
				v4c_ul( array(
					'<strong>Excelencia Académica:</strong> Ofrecemos una formación técnica sólida y actualizada donde colaboramos estrechamente con las empresas de nuestro entorno para adaptarnos a las necesidades del mercado laboral. En este ecosistema de aprendizaje, <strong><em>impulsamos diferentes proyectos de innovación en los que participan conjuntamente alumnado y profesorado, desarrollando soluciones creativas que responden a los desafíos y necesidades actuales de nuestra sociedad.</em></strong> De esta forma, transformamos el aula en un laboratorio de ideas donde el conocimiento se pone al servicio de la comunidad.',
					'<strong>Espíritu Crítico:</strong> Fomentamos la capacidad de cuestionar, analizar y proponer soluciones innovadoras ante los retos del mundo actual a través del <strong><em>modelo Ethazi</em></strong>.',
				) ),
			);

		case 'valores':
			return array(
				v4c_p( 'La ética y la responsabilidad son el eje transversal de cada una de nuestras asignaturas. Para ello, contamos con una <strong><em>Comisión de Valores que dinamiza la integración de principios éticos en el currículo, organizando talleres y proyectos de aprendizaje-servicio que conectan a nuestro alumnado con las necesidades reales de su entorno social.</em></strong>' ),
				v4c_p( 'Tal y como se menciona en el VI Plan de Formación Profesional, entendemos que la formación en valores de nuestro alumnado supone una importante aportación dentro de la formación integral que reciben.' ),
				v4c_p( 'Se trata de formar para la acción y para la puesta en práctica de los valores de manera que se puedan convertir así en hábitos cotidianos, formando para transformar, formando para lo que debería ser y formando para anticipar y construir el futuro que queremos.' ),
			);

		case 'orientacion':
			return array(
				v4c_p( 'En el Centro San Luis, nadie camina solo. Contamos con un <strong>Departamento de Orientación</strong> especializado que actúa como pilar fundamental de nuestra comunidad educativa:' ),
				v4c_ul( array(
					'<strong>Atención a la Diversidad:</strong> Identificamos y atendemos las <strong>necesidades educativas especiales</strong>, garantizando que cada alumno y alumna cuente con las adaptaciones y el apoyo necesario para un aprendizaje equitativo.',
					'<strong>Seguridad y Bienestar:</strong> Somos un espacio seguro. Aplicamos con rigor y sensibilidad todos los <strong>protocolos establecidos por el Gobierno Vasco</strong> para la prevención y actuación en casos de acoso escolar (bullying), riesgo de suicidio y violencia de género. Nuestra prioridad es la integridad física y emocional de nuestra comunidad.',
					'<strong>Atención individualizada:</strong> Contamos con un <strong><em>psicólogo</em></strong> en el departamento de orientación para <strong><em>brindar apoyo emocional y acompañamiento personalizado a nuestro alumnado,</em></strong> asegurando que su bienestar psicológico sea la base de su éxito académico y personal.',
					'<strong>Orientación Laboral y Profesional:</strong> Preparamos tu salto al mundo real. Ofrecemos <strong><em>asesoramiento personalizado para que cada estudiante encuentre su camino profesional</em></strong>, dotándolos de herramientas para la búsqueda activa de empleo y el desarrollo de su carrera.',
				) ),
			);

		case 'proyectos':
			$obj = 'Objetivos específicos y ejes de actuación';
			return array(
				v4c_ul( array(
					'<a href="#semana-bienestar">Semana de bienestar emocional</a>',
					'<a href="#creando-vinculos-3d">Creando vínculos en 3D - Acambi</a>',
					'<a href="#igualdad">Igualdad</a>',
					'<a href="#talleres-formacion">Talleres y formación</a>',
					'<a href="#dias-internacionales">Concienciación - Días internacionales</a>',
				) ),

				v4c_h( 'Semana de bienestar emocional', 2, 'semana-bienestar' ),
				v4c_p( 'Impulsar una cultura integral de cuidado y salud mental en el centro educativo a través de la Semana del Bienestar Emocional, generando espacios de visibilización, concienciación y aprendizaje práctico que doten tanto al alumnado como al equipo de trabajadores de recursos para la gestión emocional, la prevención del malestar psicológico y el fortalecimiento de la convivencia.' ),
				v4c_h( $obj, 3 ),
				v4c_ul( array(
					array( '<strong>Visibilización y Desestigmatización</strong>', array(
						'Normalizar la conversación sobre salud mental en las aulas y espacios comunes, eliminando prejuicios y tabúes asociados al sufrimiento emocional.',
						'Dar a conocer los recursos internos del centro (como los proyectos <em>Richie</em>, <em>MenteKai</em> y <em>Arnasgunea</em>) y los canales externos de apoyo a los que la comunidad educativa puede recurrir.',
					) ),
					array( '<strong>Sensibilización y Conciencia Plena</strong>', array(
						'Promover en el alumnado la empatía, la detección de señales de alerta en uno mismo y en los compañeros, y el desarrollo de la responsabilidad afectiva.',
						'Concienciar a la plantilla (docentes y PAS) sobre los factores de riesgo psicosocial en el entorno educativo y la importancia de la prevención del desgaste profesional (<em>burnout</em>).',
					) ),
					array( '<strong>Capacitación y Herramientas Prácticas</strong>', array(
						'Facilitar al alumnado estrategias de afrontamiento ante el estrés académico, la ansiedad, la presión social y la autorregulación emocional.',
						'Proporcionar al profesorado y personal del centro pautas de "cuidado al cuidador", técnicas de descompresión emocional y herramientas para la primera acogida o contención del alumnado en momentos de crisis.',
					) ),
					array( '<strong>Cohesión y Vinculación Comunitaria</strong>', array(
						'Crear alianzas con entidades y profesionales especializados en salud mental para conectar al centro con la red de apoyo comunitaria.',
						'Fomentar un sentimiento de pertenencia y apoyo mutuo que consolide al centro como un entorno seguro, saludable e inclusivo.',
					) ),
				) ),

				v4c_h( 'Creando vínculos en 3D - Acambi', 2, 'creando-vinculos-3d' ),
				v4c_p( 'Fomentar el aprendizaje STEAM (Ciencia, Tecnología, Ingeniería, Arte y Matemáticas) y la innovación social mediante un proyecto intergeneracional que impulse la inclusión y el uso de tecnologías de fabricación digital en el ámbito educativo.' ),
				v4c_h( 'Objetivos específicos', 3 ),
				v4c_ul( array(
					'<strong>Empoderar a las mujeres</strong> de ACAMBI a través de la co-creación de piezas con un alto valor emocional y simbólico.',
					'<strong>Acercar la tecnología 3D</strong> a colectivos menos familiarizados con ella mediante la realización de talleres y demostraciones en el Centro San Luis.',
					'<strong>Aportar valor técnico desde el ciclo de DAW:</strong> digitalizar y modelar las piezas, además de dar difusión al proyecto en la web de valores del centro.',
					'<strong>Promover el aprendizaje intergeneracional</strong>, permitiendo que alumnado y mujeres jubiladas compartan experiencias y conocimientos.',
					'<strong>Visibilizar la labor de ACAMBI</strong> y concienciar a la comunidad educativa sobre la realidad de sus usuarias.',
				) ),

				v4c_h( 'Igualdad', 2, 'igualdad' ),
				v4c_p( 'Consolidar en el centro un modelo educativo coeducativo, inclusivo y libre de violencias machistas mediante talleres y actividades de concienciación que promuevan la igualdad real de oportunidades, la diversidad y el respeto mutuo entre el alumnado y el personal del centro.' ),
				v4c_h( $obj, 3 ),
				v4c_ul( array(
					array( '<strong>Sensibilización y Coeducación</strong>', array(
						'Identificar y desarmar estereotipos o roles de género persistentes en la vida cotidiana, el ámbito escolar y los medios de comunicación/redes sociales.',
						'Fomentar el uso de un lenguaje inclusivo y buen trato como pilar fundamental de la convivencia diaria en el centro.',
					) ),
					array( '<strong>Prevención y Detección de Violencias de Género</strong>', array(
						'Dotar al alumnado de herramientas para detectar señales tempranas de relaciones tóxicas, ciberviolencias o ciberacoso machista (<em>red flags</em>).',
						'Sensibilizar sobre la importancia del consentimiento, el respeto a la diversidad afectivo-sexual y la prevención de agresiones en entornos de ocio y educativos.',
					) ),
					array( '<strong>Empoderamiento y Corresponsabilidad</strong>', array(
						'Promover la visibilización del papel de las mujeres en la historia, la ciencia y la sociedad (fomento de vocaciones STEAM y referentes femeninos).',
						'Impulsar la corresponsabilidad, los cuidados compartidos y la educación emocional desvinculada de los mandatos de género tradicionales.',
					) ),
					array( '<strong>Capacitación del Personal y Transformación del Centro</strong>', array(
						'Proporcionar al profesorado y al personal de administración y servicios (PAS) pautas de actuación y protocolos ante situaciones de discriminación o violencia machista.',
						'Revisar transversalmente la práctica docente y la organización del centro para integrar la perspectiva de género en las dinámicas de aula y recreos.',
					) ),
				) ),

				v4c_h( 'Talleres y formación', 2, 'talleres-formacion' ),
				v4c_p( 'Capacitar y sensibilizar a la comunidad educativa (alumnado y profesorado) en materia de valores humanos y Objetivos de Desarrollo Sostenible (ODS), mediante alianzas con entidades especializadas, para fomentar la prevención, la convivencia transformadora y el compromiso social dentro y fuera del centro.' ),
				v4c_h( 'Objetivos específicos', 3 ),
				v4c_ul( array(
					'<strong>Sensibilización y Conocimiento:</strong> Facilitar herramientas conceptuales y prácticas sobre los ODS y los valores universales para comprender los retos sociales y ambientales actuales.',
					'<strong>Prevención y Acción:</strong> Promover conductas preventivas frente a situaciones de discriminación, acoso o desigualdad, impulsando entornos escolares seguros e inclusivos.',
					'<strong>Trabajo en Red:</strong> Fortalecer la colaboración con entidades del entorno para enriquecer la propuesta formativa y conectar al centro con la red comunitaria.',
					'<strong>Capacitación del Profesorado:</strong> Dotar al equipo docente de pautas metodológicas para integrar transversalmente los ODS y la educación en valores en su práctica diaria.',
				) ),

				v4c_h( 'Concienciación - Días internacionales', 2, 'dias-internacionales' ),
				v4c_p( 'Conectar la vida de centro con los retos globales del planeta mediante la conmemoración mensual de Días Internacionales y Mundiales ligados a los Objetivos de Desarrollo Sostenible (ODS), generando una conciencia crítica, colectiva e informada en el alumnado y el personal del centro.' ),
				v4c_h( $obj, 3 ),
				v4c_ul( array(
					array( '<strong>Conocimiento y Concienciación Global</strong>', array(
						'Dar a conocer las problemáticas de la agenda global (medio ambiente, derechos humanos, erradicación de la pobreza, paz e igualdad) de forma estructurada a lo largo del curso.',
						'Contextualizar las metas de los ODS en la realidad cercana del alumnado para que entiendan el impacto local de los desafíos globales.',
					) ),
					array( '<strong>Desarrollo del Pensamiento Crítico</strong>', array(
						'Cuestionar dinámicas de consumo, insostenibilidad o injusticia social a través del análisis de datos, noticias y casos reales en las jornadas conmemorativas.',
						'Estimular el debate informado y la reflexión participativa en las aulas ante los grandes retos de la sociedad del siglo XXI.',
					) ),
					array( '<strong>Compromiso y Acción Transformadora</strong>', array(
						'Pasar de la información a la acción proponiendo pequeñas iniciativas, retos sostenibles o compromisos de aula asociados al ODS del mes.',
						'Fomentar hábitos de vida sostenibles, consumo responsable y empatía social dentro y fuera del entorno escolar.',
					) ),
					array( '<strong>Transversalidad e Implicación Comunitaria</strong>', array(
						'Integrar la perspectiva de los ODS de manera continua e interdisciplinar en las diferentes materias y dinámicas del centro, evitando acciones aisladas.',
						'Visibilizar el trabajo realizado mediante intervenciones en el centro, redes o boletines para implicar a toda la comunidad educativa.',
					) ),
				) ),
			);
	}
	return null;
}
