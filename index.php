<!DOCTYPE html>
<html lang="pt-BR">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Formulário</title>
</head>
<body>
    <div class="box">
        <form action="">
            <fieldset>
                <legend> <b>Formulário de Clientes</b> </legend>
                <br>
                <div class="inputbox">
                    <input type="text" name="nome" id="nome" class="inputuser" required>
                    <label class="labelinput" for="nome">Nome completo</label>                
                </div>
                <br><br>
                <div class="inputbox">
                    <input type="text" name="email" id="email" class="inputuser" required>
                    <label class="labelinput" for="email">E-mail</label> 
                </div> 
                <br><br> 
                <div class="inputbox">
                    <input type="tel" name="telefone" id="telefone" class="inputuser" required>
                    <label class="labelinput" for="telefone">Telefone</label>
                </div>
                <br>
                <p>Sexo:</p>
                <input class="genero" type="radio" name="genero" value="feminino" required>
                <label for="feminino">Feminino</label>
                <br> 
                <input class="genero" type="radio" name="genero" value="masculino" required>
                <label for="masculino">Masculino</label>
                <br> 
                <input class="genero" type="radio" name="genero" value="outro" required>
                <label for="outro">Outro</label>
                <br><br>
                <label for="data_nascimento"><b>Data de Nascimento:</b></label>
                <input type="date" name="data_nascimento" id="data_nascimento" required>
                <br><br>
                <div class="inputbox">
                    <input type="text" name="cidade" id="cidade" class="inputuser" required>
                    <label class="labelinput" for="cidade">Cidade</label>
                </div>  
                <br><br>
                 <div class="inputbox">
                    <input type="text" name="estado" id="estado" class="inputuser" required>
                    <label class="labelinput" for="estado">Estado</label>
                </div>
                <br><br>
                 <div class="inputbox">
                    <input type="text" name="endereco" id="endereco" class="inputuser" required>
                    <label class="labelinput" for="endereco">Endereço</label>
                </div>
                <br><br>
                <input type="submit" name="submit" id="submit">
            </fieldset>

        </form>

    </div>
</body>
</html>