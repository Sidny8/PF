<?php
    require_once "conexion.php";
//Cantiad de horas en general
    function HG($conexion){
        $sql = "select round(avg(res),2) as 'Promedio_de_Horas' from resp where idQ = 5";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_de_Horas']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                return("No se encontró nada.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    //Cantiad de horas en apps Productivas
    function HP($conexion){
        $sql = "select round(avg(r.res),2) as \"Promedio_Productiva\" from resp r join quests q on r.idQ = q.id where q.cate = 'Productiva'";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_Productiva']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                return("No se encontró nada.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    //Cantiad de horas en apps No Productivas
    function HNP($conexion){
        $sql = "select round(avg(r.res),2) as \"Promedio_No_Productiva\" from resp r join quests q on r.idQ = q.id where q.cate = 'No Productiva' and r.idQ != 5";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_No_Productiva']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                return("No se encontró nada.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    //Cantiad de horas en edades
    function EHm($conexion){
        $sql = "select round(avg(cast(r1.res as unsigned)),2) as 'Promedio_de_edad'
                from resp r1
                inner join resp r2 on r1.idU = r2.idU
                where r1.idQ = 5 and r2.res = '10 - 15 años';";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_de_edad']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                return("No se encontró nada.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }

    function EH($conexion){
        $sql = "select round(avg(cast(r1.res as unsigned)),2) as 'Promedio_de_edad'  
                from resp r1
                inner join resp r2 on r1.idU = r2.idU
                where r1.idQ = 5 and r2.res = '16- 24 años';";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_de_edad']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                return("No se encontró nada.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    function EHMy($conexion){
        $sql = "select round(avg(cast(r1.res as unsigned)),2) as 'Promedio_de_edad'
                from resp r1
                inner join resp r2 on r1.idU = r2.idU
                where r1.idQ = 5 and r2.res = '25-40 años';";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_de_edad']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                 return("No se encontró nada.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    //Promedios generales MAS DETALLADOS
    function PM($conexion){
        $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
            FROM resp r
            INNER JOIN resp r3 ON r.idU = r3.idU AND r3.idQ = 3 AND r3.res = 'Mujer' /*Sexo op2 */
            WHERE r.idQ = 5;/*cate*/
            ";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado && $resultado['promedioG'] !== null) {
                $_SESSION['ops'] = $resultado['promedioG'];
                return $_SESSION['ops'];
            } else {
                return("No se encontró nada.");
            }
        } catch (PDOException $e) {
            exit("Error en la búsqueda.");
        }
    }
    //Ver el promedio general del uso del celcular en hombres
    function PH($conexion){
        $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
            FROM resp r
            INNER JOIN resp r3 ON r.idU = r3.idU AND r3.idQ = 3 AND r3.res = 'Hombre' /*Sexo op2 */
            WHERE r.idQ = 5;/*cate*/
            ";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado && $resultado['promedioG'] !== null) {
                $_SESSION['ops'] = $resultado['promedioG'];
                return $_SESSION['ops'];
            } else {
                return("No se encontró nada.");
            }
        } catch (PDOException $e) {
            exit("Error en la búsqueda.");
        }
    }

    //OPciones de selector
    /*
    Esta parte es muy larga pero es mas que nada por culpa de los if, es probable que hay formar mas 
    optimizadas para trabajar pero al menos, la unica que se me vino a mi fue esta, y funciona.
    */
    function AUCH($conexion,$op1,$op2,$op3){
        if($op1!=''){
            if($op2!='' && $op3!=''){//Si son todas
                $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r2 ON r.idU = r2.idU AND r2.idQ = 2 AND r2.res = ? /*Edad op1 */
                    INNER JOIN resp r3 ON r.idU = r3.idU AND r3.idQ = 3 AND r3.res = ? /*Sexo op2 */
                    INNER JOIN resp r4 ON r.idU = r4.idU AND r4.idQ = 4 AND r4.res = ? /*Estudios */
                    WHERE r.idQ = 5;/*cate*/
                    ";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op1, $op2, $op3]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                        return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
                }
            }elseif ($op2!='') {//La op2(genero) y categoria, junto con la edad op1
                    $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r2 ON r.idU = r2.idU AND r2.idQ = 2 AND r2.res = ? /*Edad op1 */
                    INNER JOIN resp r3 ON r.idU = r3.idU AND r3.idQ = 3 AND r3.res = ? /*Sexo op2 */
                    WHERE r.idQ = 5;/*cate*/
                    ";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op1, $op2]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                        return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
                }
            }elseif($op3!=''){//Si son 3, con op1(edad) y op3(educativo) y op4(cate) obligatorios
                $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r2 ON r.idU = r2.idU AND r2.idQ = 2 AND r2.res = ? /*Edad op1 */
                    INNER JOIN resp r4 ON r.idU = r4.idU AND r4.idQ = 4 AND r4.res = ? /*Estudios */
                    WHERE r.idQ = 5;/*cate*/
                    ";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op1, $op3]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                        return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
                }
            }else{
                $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r2 ON r.idU = r2.idU AND r2.idQ = 2 AND r2.res = ? /*Edad op1 */
                    WHERE r.idQ = 5;/*cate*/
                    ";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op1]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                       return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                     exit("Error en la búsqueda.");
            }
            }
        }elseif($op2!=''){ 
            if($op3!=''){//Solo falta la edad(op1)
                $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r3 ON r.idU = r3.idU AND r3.idQ = 3 AND r3.res = ? /*Sexo op2 */
                    INNER JOIN resp r4 ON r.idU = r4.idU AND r4.idQ = 4 AND r4.res = ? /*Estudios */
                    WHERE r.idQ = 5;/*cate*/
                ";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op2, $op3]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                        return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
                }
            }else{
                $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r3 ON r.idU = r3.idU AND r3.idQ = 3 AND r3.res = ? /*Sexo op2 */
                    WHERE r.idQ = 5;/*cate*/
                    ";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op2]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                       return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
                }
            }
        }elseif($op3!=''){//Aqui faltaran la edad y el sexo
            $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                FROM resp r
                INNER JOIN quests q ON r.idQ = q.id
                INNER JOIN resp r4 ON r.idU = r4.idU AND r4.idQ = 4 AND r4.res = ? /*Estudios */
                WHERE r.idQ = 5;/*cate*/
                ";
            try {
                $consulta = $conexion->prepare($sql);
                $consulta->execute([$op3]);
                $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                if ($resultado && $resultado['promedioG'] !== null) {
                    $_SESSION['ops'] = $resultado['promedioG'];
                    return $_SESSION['ops'];
                } else {
                    return("No se encontró nada.");
                }
            } catch (PDOException $e) {
                exit("Error en la búsqueda.");
            }
        }else{
            return("No introdujo nada.");
        }
    }

    //OPciones de selector
    /*
    Esta parte es muy larga pero es mas que nada por culpa de los if, es probable que hay formar mas 
    optimizadas para trabajar pero al menos, la unica que se me vino a mi fue esta, y funciona.
    */
    function DOLOR($conexion,$op1,$op2,$op3,$op4){
        if($op1!=''){
            if($op2!='' && $op3!='' && $op4!=''){//Si son todas
                $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r2 ON r.idU = r2.idU AND r2.idQ = 2 AND r2.res = ? /*Edad op1 */
                    INNER JOIN resp r3 ON r.idU = r3.idU AND r3.idQ = 3 AND r3.res = ? /*Sexo op2 */
                    INNER JOIN resp r4 ON r.idU = r4.idU AND r4.idQ = 4 AND r4.res = ? /*Estudios */
                    WHERE q.cate = ? AND r.idQ != 5;/*cate*/
                    ";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op1, $op2, $op3, $op4]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                        return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
                }
            }elseif ($op2!='' && $op4!='') {//La op2(genero) y categoria, junto con la edad op1
                    $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r2 ON r.idU = r2.idU AND r2.idQ = 2 AND r2.res = ? /*Edad op1 */
                    INNER JOIN resp r3 ON r.idU = r3.idU AND r3.idQ = 3 AND r3.res = ? /*Sexo op2 */
                    WHERE q.cate = ? AND r.idQ != 5;/*cate*/
                    ";
                    /*var_dump($op1, $op2, $op3, $op4);
                    exit();*/
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op1, $op2, $op4]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                        return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
                }

            }elseif($op3!='' && $op4!=''){//Si son 3, con op1(edad) y op3(educativo) y op4(cate) obligatorios
                $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r2 ON r.idU = r2.idU AND r2.idQ = 2 AND r2.res = ? /*Edad op1 */
                    INNER JOIN resp r4 ON r.idU = r4.idU AND r4.idQ = 4 AND r4.res = ? /*Estudios */
                    WHERE q.cate = ? AND r.idQ != 5;/*cate*/
                    ";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op1, $op3, $op4]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                        return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
                }
            }elseif($op4!='') {
               $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r2 ON r.idU = r2.idU AND r2.idQ = 2 AND r2.res = ? 
                    WHERE q.cate = ? AND r.idQ != 5;/*cate*/
                    ";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op1, $op4]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                       return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
                }
            }
        }elseif($op2!=''){ 
            if($op3!='' && $op4!=''){//Solo falta la edad(op1)
                $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                FROM resp r
                INNER JOIN quests q ON r.idQ = q.id
                INNER JOIN resp r3 ON r.idU = r3.idU AND r3.idQ = 3 AND r3.res = ? /*Sexo op2 */
                INNER JOIN resp r4 ON r.idU = r4.idU AND r4.idQ = 4 AND r4.res = ? /*Estudios */
                WHERE q.cate = ? AND r.idQ != 5;/*cate*/
                ";
                /*var_dump($op2, $op3, $op4);
                exit();*/
            try {
                $consulta = $conexion->prepare($sql);
                $consulta->execute([$op2, $op3, $op4]);
                $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                if ($resultado && $resultado['promedioG'] !== null) {
                    $_SESSION['ops'] = $resultado['promedioG'];
                    return $_SESSION['ops'];
                } else {
                   return("No se encontró nada.");
                }
            } catch (PDOException $e) {
                exit("Error en la búsqueda.");
            }
            }else{
                $sql=$sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                FROM resp r
                INNER JOIN quests q ON r.idQ = q.id
                INNER JOIN resp r3 ON r.idU = r3.idU AND r3.idQ = 3 AND r3.res = ? /*Sexo op2 */
                WHERE q.cate = ? AND r.idQ != 5;/*cate*/
                ";
            try {
                $consulta = $conexion->prepare($sql);
                $consulta->execute([$op2, $op4]);
                $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                if ($resultado && $resultado['promedioG'] !== null) {
                    $_SESSION['ops'] = $resultado['promedioG'];
                    return $_SESSION['ops'];
                } else {
                   return("No se encontró nada.NO DAAAAA");
                }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
            }
            }
        }elseif($op3!='' && $op4!=''){//Aqui faltaran la edad y el sexo
            $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                    FROM resp r
                    INNER JOIN quests q ON r.idQ = q.id
                    INNER JOIN resp r4 ON r.idU = r4.idU AND r4.idQ = 4 AND r4.res = ? /*Estudios */
                    WHERE q.cate = ? AND r.idQ != 5;/*cate*/
                    ";
                    /*var_dump($op1, $op2, $op3, $op4);
                    exit();*/
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([$op3, $op4]);
                    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                    if ($resultado && $resultado['promedioG'] !== null) {
                        $_SESSION['ops'] = $resultado['promedioG'];
                        return $_SESSION['ops'];
                    } else {
                        return("No se encontró nada.");
                    }
                } catch (PDOException $e) {
                    exit("Error en la búsqueda.");
            }
        }else{//Solo categoria
            $sql="SELECT ROUND(AVG(CAST(r.res AS DECIMAL(10,2))), 2) AS promedioG
                FROM resp r
                INNER JOIN quests q ON r.idQ = q.id
                WHERE q.cate = ? AND r.idQ != 5;/*cate*/
                ";
            try {
                $consulta = $conexion->prepare($sql);
                $consulta->execute([$op4]);
                $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
                if ($resultado && $resultado['promedioG'] !== null) {
                    $_SESSION['ops'] = $resultado['promedioG'];
                    return $_SESSION['ops'];
                } else {
                   return("No se encontró nada.");
                }
            } catch (PDOException $e) {
                exit("Error en la búsqueda.");
            }
        }
    }
?>