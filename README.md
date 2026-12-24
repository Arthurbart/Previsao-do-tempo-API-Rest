# 🌦️ Previsão do Tempo — Integração com API REST

Aplicação web em PHP que consulta informações meteorológicas de uma cidade utilizando a API da [WeatherAPI](https://www.weatherapi.com/). A interface apresenta as condições atuais e uma previsão para os próximos dias.

## Funcionalidades

- Consulta meteorológica por cidade.
- Cidade padrão configurada para a primeira consulta.
- Exibição da temperatura atual, condição climática e temperaturas mínima e máxima.
- Apresentação da previsão para os próximos dias.
- Consumo de serviço externo por requisição HTTP utilizando cURL.

## Tecnologias

- PHP.
- cURL.
- API REST — WeatherAPI.
- HTML5.
- Bootstrap 4.

## Como executar

1. Instale PHP com a extensão cURL habilitada.
2. Clone o repositório:

   ```bash
   git clone https://github.com/Arthurbart/Previsao-do-tempo-API-Rest.git
   cd Previsao-do-tempo-API-Rest
   ```

3. Configure a variável de ambiente `WEATHERAPI_KEY` com uma chave válida da WeatherAPI.
4. Inicie um servidor PHP local:

   ```bash
   php -S localhost:8000
   ```

5. Acesse `http://localhost:8000`.

## Configuração da chave de API

A chave de acesso não deve ser armazenada diretamente no código-fonte ou enviada ao GitHub. Defina-a no ambiente de execução:

```bash
# Linux / macOS
export WEATHERAPI_KEY="sua_chave_aqui"
```

No Windows PowerShell:

```powershell
$env:WEATHERAPI_KEY="sua_chave_aqui"
```

> **Atenção:** uma chave foi identificada anteriormente em um arquivo versionado deste repositório. Ela deve ser revogada/rotacionada no painel da WeatherAPI, pois removê-la do arquivo atual não apaga o histórico de commits.

## Estrutura

- `index.php`: interface e apresentação dos dados meteorológicos.
- `api.php`: comunicação HTTP com o serviço externo.
- `config.php`: leitura da configuração da chave via variável de ambiente.

## Objetivo

Projeto de prática de integração entre aplicações PHP e serviços externos por meio de APIs REST.
