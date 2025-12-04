<?php


	if (!empty($_POST)) 
	{
		include_once 'conexao.php';
		$login = $_POST['usuario_cliente'];
		$senha = $_POST['senha_cliente'];
		
		$rs = $conexao->query("SELECT * FROM tb_cliente where usuario_cliente='$login'and senha_cliente='$senha'");


		$rs -> execute();
		
        if (($login == "super") && ($senha = "usuario"))
        {
           
            header('Location:home.php');
            }

		if($rs->fetch(PDO::FETCH_ASSOC) == true)
		{
             
			header('Location:home.php');
		}
		else
		{
			echo"<script>alert('Nome de usuário ou senha incorreto');</script>";
		}
	}

?> 

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../img/logo.ico" />

    <title>Cardápio</title>
    <link rel="stylesheet" href="../formatacao/style.css" />
    <link rel="stylesheet" href="../formatacao/home.css" />
    <link rel="stylesheet" type="text/css" href="../formatacao/telacarregamento.css">
</head>
<body>

<!--PreLoader-->
<div id="preloader">
        
    <div id="status">&nbsp;</div>
    <div class="loader">

            <div class="carregando"></div>
           

    </div>

</div>
<!--PreLoader-->



    <!-- modelos de pizza na lista e no carrinho -->
    <div class="models">

        <!-- pizza na lista -->
        <div class="pizza-item">
            <a href="">
                <div class="pizza-item--img"><img src="" /></div>
                <div class="pizza-item--add">+</div>
            </a>
            <div class="pizza-item--price">R$ --</div>
            <div class="pizza-item--name">--</div>
            <div class="pizza-item--desc">--</div>
        </div>

        <!-- pizza no carrinho -->
        <div class="cart--item">
            <img src="" />
            <div class="cart--item-nome">--</div>
            <div class="cart--item--qtarea">
                <button class="cart--item-qtmenos">-</button>
                <div class="cart--item--qt">1</div>
                <button class="cart--item-qtmais">+</button>
            </div>
        </div>

    </div>
    <!-- /models -->

    <!-- .menu-openner aparecera no modo mobile -->
    <header>
        <img src="../images/logo.png" class="logo"><!-- Logo da pizzaria -->
        <div class="menu-responsivo"> <!-- Menu hamburguer para o mobile -->
            <div class="linha1"></div>
            <div class="linha2"></div>
            <div class="linha3"></div>
        </div>
            <ul class="itens-menu"> <!-- Elementos clicáveis do menu (links de ancoragem) -->
                <li><a href="../home.php">Home</a></li>
                <li><a href="../home.php#cardapio">Cardápio</a></li>
                <li><a href="../home.php#localizacao">Como Chegar</a></li>
                <li><a href="../home.php#quemsomos">Quem Somos</a></li>
                <li><a href="../home.php#promocoes">Promoções</a></li>
                <li><a href="../home.php#faq">FAQ</a></li>
            </ul>
             
            <div class="menu-openner"><span>0</span>🛒</div> 
        
        
    </header>
    <!-- /menu-openner -->

    <!-- conteudo principal -->
    <main>
        
        <section id=" tradicional">

            <br><br>
        <h2>Pizzas Tradicionais</h2>
            <br><br>
        <div class="pizza-area"></div>

        </section>
        <section id="doce">
            <br><br>
        <h2>Pizzas Doces</h2>
        <br><br>
        <div class="pizza-area-doce" ></div>

        </section>

        <section  id="especial">
            <br><br>
        <h2>Pizzas Especiais</h2>
        <br><br>
        <div class="pizza-area-especial"></div>

        </section>
    </main>
    <!-- /conteudo principal -->

    <!-- aside do carrinho -->
    <aside>
        <div class="cart--area">
            <div class="menu-closer">❌</div>
            <h1>Suas Pizzas</h1>
            <div class="cart"></div>
            <div class="cart--details">
                <div class="cart--totalitem subtotal">
                    <span>Subtotal</span>
                    <span>R$ --</span>
                </div>
                <div class="cart--totalitem desconto">
                    <span>Desconto</span>
                    <span>R$ --</span>
                </div>
                <div class="cart--totalitem total big">
                    <span>Total</span>
                    <span>R$ --</span>
                </div>
                <div class="cart--finalizar">Finalizar a compra</div>
            </div>
        </div>
    </aside>
    <!-- /aside do carrinho -->

    <!-- janela modal .pizzaWindowArea -->
    <div class="pizzaWindowArea">
        <div class="pizzaWindowBody">
        
            <div class="pizzaBig">
                <img src="" />
            </div>
            <div class="pizzaInfo">
                <h1>--</h1>
                <div class="pizzaInfo--desc">--</div>
                <div class="pizzaInfo--pricearea">
                    <div class="pizzaInfo--sector">Preço</div>
                    <div class="pizzaInfo--price">
                        <div class="pizzaInfo--actualPrice">R$ --</div>
                        <div class="pizzaInfo--qtarea">
                            <button class="pizzaInfo--qtmenos">-</button>
                            <div class="pizzaInfo--qt">1</div>
                            <button class="pizzaInfo--qtmais">+</button>
                        </div>
                    </div>
                </div>
                <div class="pizzaInfo--addButton">Adicionar ao carrinho</div>
                <div class="pizzaInfo--cancelButton">Cancelar</div>
            </div>
        </div>
    </div>
    <!-- /janela modal .pizzaWindowArea -->
    <script src="../JS/pizzas.js"></script>
    <script src="../JS/scriptCarrinho.js"></script>
    <script src="../formatacao/menumobile.js"></script>
    <script src="../JS/jquery.js"></script>
<script src="../JS/carregamento.js"></script>
</body>
</html>