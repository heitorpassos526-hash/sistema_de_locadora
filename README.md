# Sistema de Locadora de Veículos (POO em PHP)

AUTORIA POR INTEGRANTE:
- Heitor Passos Ferreira - 2026016090037: responsável por Veiculo.php e VeiculoIndisponivelException.php
- Rodrigo Trajano de Carvalho Júnior - 2026106090036: responsável por Carro.php e Moto.php
- Talia RIllari Queiroz da Costa - 2026106090034: responsável por Caminhonete.php e Cliente.php
- Kenttonny Belarmino da Silva Nonato - 2026106090029: responsável por Locadora.php, index.php e VeiculoIndisponivelException.php

## Descrição do sistema
O sistema simula uma locadora de veículos com três tipos de veículo: carro, moto e caminhonete. Cada tipo calcula o valor do aluguel de forma diferente: o carro tem desconto a partir de 3 dias, a moto cobra um valor extra por quilômetro rodado acima do limite do contrato e a caminhonete cobra a diária simples. A locadora cadastra veículos, aluga pela placa e registra a devolução. Se o veículo não existe ou já está alugado, o sistema lança uma exceção própria, tratada com try/catch no index.php.


