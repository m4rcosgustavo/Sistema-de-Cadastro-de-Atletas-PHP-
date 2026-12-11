SISTEMA DE CADASTRO DE ATLETAS - PHP + MYSQL
=============================================

TECNOLOGIAS
- PHP sem framework e sem ORM
- MySQL
- PDO com prepared statements
- HTML5 e CSS3
- Apache

1) COPIAR O PROJETO PARA O APACHE (Debian)
   sudo mkdir -p /var/www/meusistema
   sudo cp -r Sistema-de-Cadastro-de-Atletas-PHP/* /var/www/meusistema/
   sudo chown -R www-data:www-data /var/www/meusistema

2) INSTALAR OS PACOTES (se ainda não estiverem instalados)
   sudo apt update
   sudo apt install apache2 php libapache2-mod-php php-mysql mysql-server -y

3) INICIAR OS SERVIÇOS
   sudo systemctl enable --now apache2
   sudo systemctl enable --now mysql

4) CRIAR BANCO E USUÁRIO
   No terminal, execute:
   sudo mysql < /var/www/meusistema/banco.sql

   O arquivo cria o banco sistema_atletas, as tabelas usuarios e atletas,
   e o usuário MySQL sistema_atletas com senha senha123.
   Para alterar a senha, edite banco.sql e includes/conexao.php com o mesmo valor.

5) CONFIGURAR O ENDEREÇO LOCAL
   Criar o arquivo:
   sudo nano /etc/apache2/sites-available/meusistema.conf

   Colocar este conteúdo:
   <VirtualHost *:80>
       ServerName www.meusistema.local
       DocumentRoot /var/www/meusistema
       <Directory /var/www/meusistema>
           AllowOverride All
           Require all granted
       </Directory>
       ErrorLog ${APACHE_LOG_DIR}/meusistema_error.log
       CustomLog ${APACHE_LOG_DIR}/meusistema_access.log combined
   </VirtualHost>

   Ativar o site:
   sudo a2ensite meusistema.conf
   sudo a2dissite 000-default.conf
   sudo systemctl reload apache2

6) CONFIGURAR O NOME NO DEBIAN
   sudo nano /etc/hosts

   Adicionar:
   127.0.0.1 www.meusistema.local

7) TESTAR
   No navegador da própria máquina virtual, acessar:
   http://www.meusistema.local

   Se o navegador estiver no computador hospedeiro e o Debian em VM,
   o endereço 127.0.0.1 do hospedeiro não aponta para a VM. Nesse caso,
   configurar o hosts do computador hospedeiro usando o IP da VM e
   garantir que a rede da VM permita o acesso.

FUNCIONALIDADES
- Cadastro de usuário e login
- Senhas armazenadas com password_hash
- Listagem e busca de atletas (SELECT)
- Cadastro de atletas (INSERT)
- Edição de atletas (UPDATE)
- Exclusão de atletas (DELETE)
- Consultas com PDO e parâmetros preparados
- Controle de sessão e proteção das páginas internas

IMPORTANTE
O projeto original usava Python, Flask, Flask-Login, SQLAlchemy e SQLite.
Esta versão foi convertida para PHP puro e MySQL. Não utiliza ORM.
