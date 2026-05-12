
# Funcionalidades

✅ Cadastro de usuário  
✅ Login com e-mail e senha  
✅ Logout  
✅ Senha criptografada com password_hash()  
✅ Proteção de rotas com AuthFilter  
✅ Flash messages  
✅ Sessões de usuário  

# Estrutura do projeto

app/
├─ Controllers/
│ ├─ AuthController.php
│ ├─ FeedController.php
├─ Filters/
│ └─ AuthFilter.php
├─ Models/
│ └─ UsuarioModel.php
├─ Views/
│ ├─ auth/
│ │ ├─ login.php
│ │ └─ register.php
│ └─ feed.php


# Rotas principais

| Rota | Função |
|---|---|
| /login | Tela de login |
| /register | Tela de cadastro |
| /feed | Feed protegido |
| /logout | Logout |

## 1. Testar cadastro

1. Clique em **Criar conta**

2. Preencha:
   - Nome   
   - E-mail   
   - Senha   
   - Confirmar senha
   
3. Clique em **Cadastrar**
   
   O sistema irá salvar o usuário no banco de dados com a senha criptografada.
   
## 2. Testar login

1. Faça login utilizando:  

   - E-mail cadastrado  
   - Senha cadastrada
   
2. Após login, o usuário será redirecionado para o feed.
   
## 3. Testar proteção de rotasTente acessar diretamente:

http://localhost:8080/feed sem estar logado.

O sistema deve redirecionar automaticamente para: /login

## 4. Testar logout

1. Clique em **Sair**
2. A sessão será destruída
3. O usuário será redirecionado para a tela de login

# Autor

Diego Ferreira Camargo