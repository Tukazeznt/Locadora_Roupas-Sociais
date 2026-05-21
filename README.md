O sistema de locadora de roupas sociais foi desenvolvido em PHP utilizando Programação Orientada a Objetos (POO),
com o objetivo de gerenciar o cadastro, aluguel, devolução e exclusão de roupas sociais, como ternos e vestidos.
O projeto também conta com sistema de login e controle de permissões para administradores, garantindo maior segurança 
no acesso às funcionalidades do sistema.

Ao iniciar o sistema, o usuário precisa realizar login para acessar a plataforma. A autenticação é feita através da 
classe Auth, que verifica se o usuário está autenticado. Caso o usuário não esteja logado, ele é redirecionado 
automaticamente para a tela de login.

O sistema possui diferentes níveis de acesso. Apenas usuários administradores podem adicionar roupas, deletar registros,
realizar alugueis e efetuar devoluções. Essa verificação é feita utilizando métodos de controle de permissão dentro da 
aplicação.

As roupas cadastradas no sistema podem ser do tipo Terno ou Vestido. Durante o cadastro, o administrador informa o modelo,
tamanho e tipo da roupa. Após isso, a peça é adicionada à lista de roupas disponíveis da locadora.

Além do cadastro, o sistema permite realizar o aluguel das roupas. O administrador informa a quantidade de dias desejados 
para o aluguel, e o sistema processa a locação da peça selecionada. Também é possível devolver roupas alugadas, alterando 
novamente o status para disponível.

Outra funcionalidade importante é o cálculo de previsão de aluguel. O usuário pode selecionar o tipo de roupa e informar a 
quantidade de dias desejada, e o sistema calcula automaticamente uma estimativa de valor do aluguel.

A interface do sistema foi desenvolvida utilizando Bootstrap 5, tornando o layout moderno, organizado e responsivo para 
diferentes tamanhos de tela. O sistema também utiliza Bootstrap Icons para melhorar a aparência visual dos botões e 
informações do usuário.

Durante o desenvolvimento do projeto, foram aplicados conceitos fundamentais de Programação Orientada a Objetos, como
encapsulamento, herança, polimorfismo e abstração. As classes foram organizadas em diferentes camadas, separando Models,
Services, Views e arquivos de configuração, facilitando a manutenção e organização do código.

Para executar o projeto, é necessário possuir um ambiente servidor local, como o XAMPP, além do Composer para 
gerenciamento das dependências do PHP. Após instalar as dependências e iniciar o Apache, o sistema pode ser acessado
pelo navegador através do localhost.

O principal objetivo desta atividade foi aplicar os conhecimentos de Programação
