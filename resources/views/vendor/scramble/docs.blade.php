<!doctype html>
<html lang="pt-BR" data-theme="{{ $config->renderer()->get('theme', 'light') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="color-scheme" content="{{ $config->renderer()->get('theme', 'light') }}">
    <title>{{ $config->get('ui.title') }} · bem.me</title>
    @php($brandIcon = 'data:image/svg+xml;base64,'.base64_encode(file_get_contents(resource_path('brand/icone.svg'))))
    @php($brandLogo = 'data:image/svg+xml;base64,'.base64_encode(file_get_contents(resource_path('brand/logo.svg'))))
    <link rel="icon" type="image/svg+xml" href="{{ $brandIcon }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap">

    <script src="https://unpkg.com/@stoplight/elements@8.4.2/web-components.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/@stoplight/elements@8.4.2/styles.min.css">

    @include('scramble::dev-tools', ['renderer' => 'elements'])

    <script>
        const originalFetch = window.fetch;

        // intercept TryIt requests and add the XSRF-TOKEN header,
        // which is necessary for Sanctum cookie-based authentication to work correctly
        window.fetch = (url, options) => {
            const CSRF_TOKEN_COOKIE_KEY = "XSRF-TOKEN";
            const CSRF_TOKEN_HEADER_KEY = "X-XSRF-TOKEN";
            const getCookieValue = (key) => {
                const cookie = document.cookie.split(';').find((cookie) => cookie.trim().startsWith(key));
                return cookie?.split("=")[1];
            };

            const updateFetchHeaders = (
                headers,
                headerKey,
                headerValue,
            ) => {
                if (headers instanceof Headers) {
                    headers.set(headerKey, headerValue);
                } else if (Array.isArray(headers)) {
                    headers.push([headerKey, headerValue]);
                } else if (headers) {
                    headers[headerKey] = headerValue;
                }
            };
            const csrfToken = getCookieValue(CSRF_TOKEN_COOKIE_KEY);
            if (csrfToken) {
                const { headers = new Headers() } = options || {};
                updateFetchHeaders(headers, CSRF_TOKEN_HEADER_KEY, decodeURIComponent(csrfToken));
                return originalFetch(url, {
                    ...options,
                    headers,
                });
            }

            return originalFetch(url, options);
        };
    </script>

    <style>
        html, body { margin:0; height:100%; }

        /* Marca bem.me (mesma paleta do painel): linho, areia, marrom profundo, azul profundo, azul sereno. */
        :root, [data-theme="light"] {
            --font-ui: "Inter", ui-sans-serif, system-ui, sans-serif !important;
            --font-prose: "Inter", ui-sans-serif, system-ui, sans-serif !important;
            --color-primary: #18223C !important;
            --color-primary-dark: #0F1730 !important;
            --color-primary-darker: #0A1022 !important;
            --color-primary-light: #3A4766 !important;
            --color-primary-tint: #E1E5EE !important;
            --color-on-primary: #FFFFFF !important;
            --color-success: #4A5441 !important;
            --color-success-dark: #3B4334 !important;
            --color-success-darker: #2C3227 !important;
            --color-success-light: #6B7760 !important;
            --color-success-tint: #E3E6DD !important;
            --color-link: #1E3938 !important;
            --color-link-dark: #142726 !important;
            --color-text: #18223C !important;
            --color-text-heading: #18223C !important;
            --color-text-paragraph: #2B3550 !important;
            --color-text-muted: #7A6C63 !important;
            --color-text-light: #92837A !important;
            --color-canvas: #FBFAF7 !important;
            --color-canvas-pure: #FFFFFF !important;
            --color-canvas-tint: #F3F0EB !important;
            --color-canvas-50: #F3F0EB !important;
            --color-canvas-100: #E5E1DA !important;
            --color-canvas-200: #D9D1C4 !important;
            --color-canvas-300: #CFC3B2 !important;
            --color-canvas-dialog: #FFFFFF !important;
            --color-border-light: #E5E1DA !important;
            --color-border-input: #CFC3B2 !important;
            --color-border-button: #CFC3B2 !important;
        }
        /* Caixas escuras (exemplos, corpo, resposta, "Enviar requisição"): marrom escuro #241B14, texto linho, botão azul sereno. */
        .sl-inverted:not(.sl-inverted .sl-inverted) {
            --canvas-h: 26 !important; --canvas-s: 29% !important; --canvas-l: 11% !important;
            --text-h: 37 !important; --text-s: 18% !important; --text-l: 88% !important;
            --primary-h: 188 !important; --primary-s: 41% !important; --primary-l: 72% !important;
            --color-canvas: #241B14 !important;
            --color-canvas-pure: #1C150F !important;
            --color-canvas-tint: #2E231A !important;
            --color-canvas-50: #2E231A !important;
            --color-canvas-100: #33271D !important;
            --color-canvas-200: #403228 !important;
            --color-canvas-300: #4D3C2F !important;
            --color-canvas-dialog: #2E231A !important;
            --color-border: rgba(229, 225, 218, 0.16) !important;
            --color-border-light: rgba(229, 225, 218, 0.10) !important;
            --color-border-input: rgba(229, 225, 218, 0.22) !important;
            --color-border-button: rgba(229, 225, 218, 0.22) !important;
            --color-primary: #9CCCD3 !important;
            --color-primary-dark: #86BAC2 !important;
            --color-primary-darker: #6FA6AF !important;
            --color-primary-light: #B5DAE0 !important;
            --color-on-primary: #18223C !important;
        }
        .sl-inverted:not(.sl-inverted .sl-inverted) .sl-bg-canvas,
        .sl-inverted:not(.sl-inverted .sl-inverted).sl-bg-canvas { background-color: #241B14 !important; }

        /* Logo horizontal centralizada no topo do menu, com o nome da API embaixo. */
        #docs div:has(> div > img[alt="logo"]) { flex-direction: column; align-items: center; text-align: center; gap: 10px; margin-left: 0 !important; width: 100%; }
        #docs div:has(> img[alt="logo"]) { margin-right: 0 !important; border-radius: 0 !important; }
        #docs img[alt="logo"] { width: auto !important; height: 34px !important; max-width: 100%; }

        /* Ícones em marrom escuro (fora das caixas escuras). Os do menu vêm com a cor no atributo style (roxo), daí o !important. */
        #docs .svg-inline--fa { color: #241B14 !important; }
        #docs .sl-inverted .svg-inline--fa { color: inherit !important; }

        #docs h1, #docs h2 { font-family: "Fraunces", Georgia, serif; font-weight: 600; letter-spacing: -0.01em; }
        /* Selo "powered by Stoplight" do rodapé do menu. */
        #docs a[href*="stoplight.io"] { display: none !important; }
        body { background-color: var(--color-canvas); }
        /* issues about the dark theme of stoplight/mosaic-code-viewer using web component:
         * https://github.com/stoplightio/elements/issues/2188#issuecomment-1485461965
         */
        [data-theme="dark"] .token.property {
            color: rgb(128, 203, 196) !important;
        }
        [data-theme="dark"] .token.operator {
            color: rgb(255, 123, 114) !important;
        }
        [data-theme="dark"] .token.number {
            color: rgb(247, 140, 108) !important;
        }
        [data-theme="dark"] .token.string {
            color: rgb(165, 214, 255) !important;
        }
        [data-theme="dark"] .token.boolean {
            color: rgb(121, 192, 255) !important;
        }
        [data-theme="dark"] .token.punctuation {
            color: #dbdbdb !important;
        }
    </style>
</head>
<body style="height: 100vh; overflow-y: hidden">
<elements-api
    id="docs"
    logo="{{ $brandLogo }}"
    @foreach($config->renderer()->all(except: ['theme']) as $key => $value)
        @continue(! $value)
        {{ $key }}="{{ $value === true ? 'true' : ($value === false ? 'false' : $value) }}"
    @endforeach
/>
<script>
    (async () => {
        const docs = document.getElementById('docs');
        docs.apiDescriptionDocument = @json($spec);
    })();
</script>

<script>
    // O Stoplight Elements não tem opção de idioma: troca na tela os textos fixos dele (só o texto inteiro do trecho).
    (() => {
        const exact = {
            'Overview': 'Visão geral',
            'Endpoints': 'Rotas',
            'Schemas': 'Esquemas',
            'Send API Request': 'Enviar requisição',
            'Request': 'Requisição',
            'Response': 'Resposta',
            'Responses': 'Respostas',
            'Response Example': 'Exemplo de resposta',
            'Body': 'Corpo',
            'Headers': 'Cabeçalhos',
            'Parameters': 'Parâmetros',
            'Query Parameters': 'Parâmetros da URL',
            'Path Parameters': 'Parâmetros do caminho',
            'Security': 'Segurança',
            'Authorization': 'Autorização',
            'API Base URL': 'Endereço base da API',
            'Server': 'Servidor',
            'Mock Server': 'Servidor simulado',
            'Not Set': 'Não definido',
            'required': 'obrigatório',
            'Example': 'Exemplo',
            'Default': 'Padrão',
            'Copy': 'Copiar',
            'Copied': 'Copiado',
            'Collapse': 'Recolher',
            'Error': 'Erro',
        };
        const prefixes = [['Request Sample: ', 'Exemplo de requisição: '], ['Response Example: ', 'Exemplo de resposta: '], ['Copied Server URL', 'Endereço copiado']];
        const translate = (node) => {
            const text = node.nodeValue.trim();
            if (!text) return;
            if (exact[text]) { node.nodeValue = node.nodeValue.replace(text, exact[text]); return; }
            for (const [from, to] of prefixes) {
                if (node.nodeValue.startsWith(from)) { node.nodeValue = to + node.nodeValue.slice(from.length); return; }
            }
        };
        const walk = (root) => {
            const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
            while (walker.nextNode()) translate(walker.currentNode);
        };
        const start = () => {
            walk(document.body);
            new MutationObserver((changes) => {
                for (const change of changes) {
                    if (change.type === 'characterData') translate(change.target);
                    change.addedNodes.forEach((n) => n.nodeType === Node.TEXT_NODE ? translate(n) : walk(n));
                }
            }).observe(document.body, { childList: true, subtree: true, characterData: true });
        };
        document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', start) : start();
    })();
</script>

@if($config->renderer()->get('theme', 'light') === 'system')
    <script>
        var mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

        function updateTheme(e) {
            if (e.matches) {
                window.document.documentElement.setAttribute('data-theme', 'dark');
                window.document.getElementsByName('color-scheme')[0].setAttribute('content', 'dark');
            } else {
                window.document.documentElement.setAttribute('data-theme', 'light');
                window.document.getElementsByName('color-scheme')[0].setAttribute('content', 'light');
            }
        }

        mediaQuery.addEventListener('change', updateTheme);
        updateTheme(mediaQuery);
    </script>
@endif
</body>
</html>
