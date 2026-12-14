
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/conexion.php';

try {

    $sql = "
        SELECT
            YEAR(r.fecha_evento) AS anio,
            MONTH(r.fecha_evento) AS numero_mes,

            CASE MONTH(MIN(r.fecha_evento))
                WHEN 1 THEN 'Enero'
                WHEN 2 THEN 'Febrero'
                WHEN 3 THEN 'Marzo'
                WHEN 4 THEN 'Abril'
                WHEN 5 THEN 'Mayo'
                WHEN 6 THEN 'Junio'
                WHEN 7 THEN 'Julio'
                WHEN 8 THEN 'Agosto'
                WHEN 9 THEN 'Septiembre'
                WHEN 10 THEN 'Octubre'
                WHEN 11 THEN 'Noviembre'
                WHEN 12 THEN 'Diciembre'
            END AS mes,

            SUM(
                r.cantidad_personas * m.precio_por_persona
            ) AS total_ingresos

        FROM reserva r

        INNER JOIN menu m
            ON r.id_menu = m.id_menu

        WHERE UPPER(TRIM(r.estado)) = 'CONFIRMADA'

        GROUP BY
            YEAR(r.fecha_evento),
            MONTH(r.fecha_evento)

        ORDER BY
            anio,
            numero_mes
    ";

    $consulta = $conexion->prepare($sql);
    $consulta->execute();

    $datos = $consulta->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(
        $datos,
        JSON_UNESCAPED_UNICODE
    );

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

}
