<link rel="stylesheet" href="../style.css">

<div class="form-container">

    <div class="form-box">
        <h2>🍔 Cadastrar Produto</h2>

        <form method="POST">

            <input type="text" name="nome" placeholder="Nome do produto" required>

            <input type="text" name="descricao" placeholder="Descrição">

            <input type="text" name="categoria" placeholder="Categoria (Ex: Lanche, Bebida)">

            <input type="number" step="0.01" name="preco" placeholder="Preço">

            <select name="disponibilidade">
                <option value="disponivel">Disponível</option>
                <option value="indisponivel">Indisponível</option>
            </select>

            <button type="submit">Cadastrar</button>

        </form>

        <a href="../painel.php">⬅ Voltar</a>

    </div>

</div>