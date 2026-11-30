# Sistema de Locadora de Veículos (POO em PHP)

Trabalho avaliativo de Programação Orientada a Objetos.

## Descrição do sistema
O sistema simula uma locadora de veículos com três tipos de veículo: carro, moto e caminhonete. Cada tipo calcula o valor do aluguel de forma diferente: o carro tem desconto a partir de 3 dias, a moto cobra um valor extra por quilômetro rodado acima do limite do contrato e a caminhonete cobra a diária simples. A locadora cadastra veículos, aluga pela placa e registra a devolução. Se o veículo não existe ou já está alugado, o sistema lança uma exceção própria, tratada com try/catch no index.php.

## Tabela de técnicas

| Técnica | Onde foi implementada |
|---|---|
| Classe abstrata | `Veiculo.php` (`abstract class Veiculo`, método abstrato `calcularAluguel`) |
| Herança | `Carro.php`, `Moto.php` e `Caminhonete.php` (`extends Veiculo`) |
| Polimorfismo | `index.php` (`foreach` chamando `calcularAluguel(7)` em cada `Veiculo`) |
| Encapsulamento | Atributos `private`/`protected` com getters e setters em todas as classes |
| Exceção customizada | `VeiculoIndisponivelException.php`, lançada em `Locadora.php` e tratada com `try/catch` em `index.php` |
| Membro estático | `Veiculo::$totalVeiculos` e `Veiculo::getTotalVeiculos()` |
| Constante | `Veiculo::DIAS_MAXIMOS` |

## Autoria por integrante
- Heitor Passos Ferreira - 2026106090037: responsável por Veiculo.php e VeiculoIndisponivelException.php (em conjunto com Kenttonny)
- Rodrigo Trajano de Carvalho Júnior - 2026106090036: responsável por Carro.php e Moto.php
- Talia Rillari Queiroz da Costa - 2026106090034: responsável por Caminhonete.php e Cliente.php
- Kenttonny Belarmino da Silva Nonato - 2026106090029: responsável por Locadora.php, index.php e VeiculoIndisponivelException.php (em conjunto com Heitor)