<?php


    /* INÍCIO DO PROGRAMA


    1. Criar uma lista contendo algumas tarefas
       └── cada tarefa deve possuir as informações que você decidiu


    2. Criar uma função
       ├── receber os dados necessários
       ├── realizar uma determinada ação
       └── retornar ou exibir o resultado


    3. Percorrer a lista de tarefas
       ├── pegar uma tarefa por vez
       ├── utilizar a função quando necessário
       └── apresentar as informações da tarefa


    4. Verificar se existem tarefas concluídas ou pendentes
       └── usar uma condição para diferenciar os casos


    5. Exibir o resultado final


    FIM DO PROGRAMA */




    $list = array(
        array("nome" => "Estudar", "status" => "pendente"),
        array("nome" => "Trabalhar", "status" => "pendente"),
        array("nome" => "Dormir", "status" => "pendente"),
        array("nome" => "Comer", "status" => "pendente"),
        array("nome" => "Exercitar", "status" => "pendente")
    );




    function atualizarStatus($tarefa, $novoStatus) {
        $tarefa['status'] = $novoStatus;


        return $tarefa;
    }




    $list[0] = atualizarStatus($list[0], "concluída");




    foreach ($list as $tarefa) {


        echo "<div>";


        echo "<h2>Tarefa: " . $tarefa['nome'] . "</h2>";


        echo "<p>Status: " . $tarefa['status'] . "</p>";


        if ($tarefa['status'] == "concluída") {
            echo "<p>Esta tarefa foi concluída.</p>";
        } else {
            echo "<p>Esta tarefa ainda está pendente.</p>";
        }


        echo "</div>";


    }


    ?>
