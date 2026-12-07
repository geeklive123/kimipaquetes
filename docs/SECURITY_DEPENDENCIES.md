# Actualización de seguridad de dependencias

La auditoría del lockfile anterior identificó 35 avisos en ocho paquetes Composer y seis entradas vulnerables en npm. La actualización conserva PHP 8.4 y Laravel 13, sin modificar reglas comerciales.

## Paquetes Composer actualizados

| Paquete | Anterior | Corregido |
| --- | --- | --- |
| `laravel/framework` | v13.30.1 | v13.45.0 |
| `laravel/prompts` | v0.3.24 | v0.3.28 |
| `league/commonmark` | 2.10.0 | 2.10.11 |
| `symfony/http-foundation` | v8.1.6 | v8.2.0 |
| `symfony/http-kernel` | v8.1.6 | v8.1.13 |
| `symfony/mailer` | v8.1.5 | v8.1.12 |
| `symfony/mime` | v8.1.6 | v8.2.0 |
| `symfony/polyfill-deepclone` | — | v1.44.1 |
| `symfony/routing` | v8.1.6 | v8.1.12 |
| `symfony/yaml` | v8.1.6 | v8.1.13 |

## Avisos Composer identificados

| Paquete | Aviso | Resumen |
| --- | --- | --- |
| `laravel/framework` | [CVE-2026-142610](https://github.com/advisories/GHSA-c25c-x5r7-2v5m) | Laravel: Numeric validation can exhaust resources via extreme exponent input |
| `laravel/framework` | [CVE-2026-142637](https://github.com/advisories/GHSA-ch34-gjmh-c4hp) | Laravel: Fluent Rule::exists() and Rule::unique() where() values can be interpreted as reserved predicates instead of literal values |
| `laravel/framework` | [CVE-2026-142644](https://github.com/advisories/GHSA-h84h-g58v-xg2h) | Laravel: Quadratic regex backtracking in the decimal validation rule can cause denial of service |
| `laravel/framework` | [CVE-2026-142643](https://github.com/advisories/GHSA-wwq3-m3j5-wv66) | Laravel: Validation exists rule can be bypassed with integer or boolean input on MySQL/MariaDB |
| `laravel/framework` | [CVE-2026-142624](https://github.com/advisories/GHSA-f3ph-5p6j-34xr) |  Laravel: Nested sometimes validation rules skipped when value is __missing__ |
| `laravel/framework` | [CVE-2026-142623](https://github.com/advisories/GHSA-cgwv-q695-mj8g) | Laravel: Unbounded $ref chain resolution in Illuminate\JsonSchema\Deserializer allows denial of service |
| `laravel/framework` | [CVE-2026-142642](https://github.com/advisories/GHSA-hv67-wfqj-w9xv) | Laravel: XSS via unescaped Stringable values in Blade component attribute bag |
| `laravel/framework` | [CVE-2026-142641](https://github.com/advisories/GHSA-hxc4-wvjf-r59p) | Laravel: File validation bypass via empty input field colliding with an upload in Request::all() |
| `laravel/framework` | [CVE-2026-142638](https://github.com/advisories/GHSA-9966-43cq-4mpr) | Laravel: Unescaped bound attributes on Blade dynamic components that resolve to class-based components |
| `laravel/framework` | [CVE-2026-142625](https://github.com/advisories/GHSA-cvfq-f547-rv2g) | Laravel: Denial of service in email validation via oversized Unicode domains |
| `laravel/framework` | [CVE-2026-142635](https://github.com/advisories/GHSA-559m-v249-7qw2) | Laravel: IP Spoofing via Host Header in TrustProxies Middleware Forge/Vapor Auto-Detection |
| `laravel/framework` | [CVE-2026-142626](https://github.com/advisories/GHSA-5xc4-gpwg-p8wq) | Laravel: Markdown secured encoding bypassed when Blade views are cached |
| `laravel/framework` | [CVE-2026-142634](https://github.com/advisories/GHSA-6pxv-c29g-cc5h) | Laravel: Eloquent mass-assignment guard bypass via attribute-name normalization mismatch |
| `laravel/framework` | [CVE-2026-142645](https://github.com/advisories/GHSA-v5ch-g375-82r6) | Laravel: Temporary signed URL expiration bypass |
| `laravel/framework` | [CVE-2026-142647](https://github.com/advisories/GHSA-6rv8-qj5v-p8ch) | Laravel: Temporary signed URL expiration bypass via unencoded numeric-keyed route parameters |
| `laravel/framework` | [CVE-2026-142611](https://github.com/advisories/GHSA-cq3g-fj94-c8p3) | Laravel: Empty array key validation bypass |
| `laravel/framework` | [CVE-2026-142612](https://github.com/advisories/GHSA-8h64-cpq2-9h2g) | Laravel: Denial of service via crafted JSON request body |
| `laravel/framework` | [CVE-2026-128083](https://github.com/advisories/GHSA-63hm-g96r-2m2q) | Laravel: Task Output Injection - Concurrency Process |
| `league/commonmark` | [PKSA-m2dq-1fhr-29b1](https://github.com/advisories/GHSA-97jj-33gv-5xf9) | league/commonmark: DisallowedRawHtml bypassed when a disallowed tag name ends the raw-HTML literal |
| `league/commonmark` | [PKSA-m4t9-vsgq-8khn](https://github.com/advisories/GHSA-3q6v-r5mr-hxv8) | league/commonmark: Quadratic-time denial of service in the GitHub Flavored Markdown Table extension block-start scan |
| `symfony/http-foundation` | [CVE-2026-121619](https://github.com/symfony/symfony/security/advisories/GHSA-xg2q-4rrq-657q) | The "private_ranges" Trusted Proxies Shortcut Trusts Clients Presenting an IPv4-Mapped, 6to4, Teredo or NAT64 Address as Reverse Proxies |
| `symfony/http-foundation` | [CVE-2026-133748](https://symfony.com/cve-2026-133748) | CVE-2026-133748: NoPrivateNetworkHttpClient With Custom Subnets Lets IPv4-Mapped Addresses Through |
| `symfony/http-foundation` | [CVE-2026-135802](https://symfony.com/cve-2026-135802) | CVE-2026-135802: Generated URLs Can Point to a Host Chosen by the Client |
| `symfony/http-foundation` | [CVE-2026-135801](https://symfony.com/cve-2026-135801) | CVE-2026-135801: Path Rules Enforced in Front of PHP Can Be Bypassed by Appending the Path to the Script Name |
| `symfony/http-foundation` | [CVE-2026-118514](https://symfony.com/cve-2026-118514) | CVE-2026-118514: HEAD Requests Bypass the methods Option of security.access_control Rules and Firewalls: Incomplete Fix for CVE-2026-45075 |
| `symfony/http-foundation` | [CVE-2026-108082](https://symfony.com/cve-2026-108082) | CVE-2026-108082: ReDoS in HeaderUtils::split() Reachable Through the Cache-Control Request Header |
| `symfony/http-kernel` | [CVE-2026-133743](https://symfony.com/cve-2026-133743) | CVE-2026-133743: Inline Fragments Let Untrusted Forwarded Headers Change the URLs of asset() and absolute_url(): Incomplete Fix for CVE-2026-123339 |
| `symfony/http-kernel` | [CVE-2026-123339](https://github.com/symfony/symfony/security/advisories/GHSA-wg5q-m2ww-f3c9) | Inline Fragments Let Untrusted Forwarded Headers Set the Host, Scheme and Port of the URLs Generated for the Main Request |
| `symfony/mailer` | [CVE-2026-133751](https://symfony.com/cve-2026-133751) | CVE-2026-133751: Mailer's require_tls Can Be Bypassed by a Man in the Middle |
| `symfony/mailer` | [CVE-2026-133755](https://symfony.com/cve-2026-133755) | CVE-2026-133755: Mailer Trusts Replies That a Man in the Middle Injects Right After STARTTLS |
| `symfony/mime` | [CVE-2026-45070](https://symfony.com/cve-2026-45070) | CVE-2026-45070: Email Header Injection via Non-Token Characters in Mime Parameter Names |
| `symfony/routing` | [CVE-2026-133746](https://symfony.com/cve-2026-133746) | CVE-2026-133746: UrlGenerator Can Still Generate URLs to Another Host: Incomplete Fix for CVE-2026-45065 |
| `symfony/routing` | [CVE-2026-133754](https://symfony.com/cve-2026-133754) | CVE-2026-133754: UrlGenerator Lets Host Placeholder Values Send Generated URLs to Another Host |
| `symfony/routing` | [CVE-2026-118516](https://symfony.com/cve-2026-118516) | CVE-2026-118516: Host Placeholders Can Match the Start of the Path in Compiled URL Matchers, Bypassing Path-Based Access Control |
| `symfony/yaml` | [CVE-2026-123792](https://github.com/symfony/symfony/security/advisories/GHSA-hwfg-qwvh-2wfx) | Exponential and Quadratic Parse Times in the YAML Parser Let a Single Document Hold a Process |

## Auditoría npm inicial

| Paquete | Gravedad | Aviso o dependencia afectada |
| --- | --- | --- |
| `concurrently` | critical | Depende de `shell-quote` |
| `postcss-selector-parser` | moderate | [PostCSS: Quadratic complexity in flat selector parsing allows CPU exhaustion](https://github.com/advisories/GHSA-rj75-hqrm-r3gf) |
| `shell-quote` | critical | [shell-quote: `quote()` command injection via a line terminator in a token after a `{ comment }` token](https://github.com/advisories/GHSA-pqg4-j6r4-53mv) |
| `source-map-js` | high | [source-map-js allows event-loop denial of service through indexed source-map section offsets](https://github.com/advisories/GHSA-68fv-2mgg-jv7q) |
| `vite` | high | [launch-editor: escapeCmdArgs() omits % escaping on Windows](https://github.com/advisories/GHSA-698v-4r3x-3vcv) |
| `vite` | high | [launch-editor: Editor CLI flag misinterpretation causing arbitrary command execution for some editors](https://github.com/advisories/GHSA-r825-w8mm-5pxw) |
| `vite` | high | [launch-editor: `fs.existsSync()` existence check can be bypassed on Windows](https://github.com/advisories/GHSA-587h-7wmj-h5pm) |
| `vite` | high | [Vite: Cross origin script execution through Vite custom middleware](https://github.com/advisories/GHSA-9jrq-w75r-8gcw) |
| `vite` | high | [Vite: Files outside `server.fs.allow` could be served when project paths match system paths on non-Windows machine](https://github.com/advisories/GHSA-rq7h-c2jc-7f22) |
| `vite` | high | [Vite: First 4 bytes of files outside of `server.fs` setting is exposed by `?vite-wasm-instance`](https://github.com/advisories/GHSA-vfpm-58rq-9qcg) |
| `ws` | high | [ws: Memory exhaustion DoS via unbounded automatic pong responses](https://github.com/advisories/GHSA-37g9-w4hg-h9qr) |

## Cambios npm principales

| Paquete | Anterior | Corregido |
| --- | --- | --- |
| `@zxing/browser` | 0.2.1 | 0.1.5 |
| `@zxing/library` | 0.23.0 | 0.21.3 |
| `vite` | 8.2.2 | 8.4.1 |
| `concurrently` | 10.0.5 | 10.1.0 |
| `shell-quote` | 1.9.0 | 1.12.0 |
| `source-map-js` | 1.2.1 | 1.3.0 |
| `postcss-selector-parser` | 6.1.4 | 6.1.6 |
| `ws` | 8.21.3 | 8.23.1 |

La entrada `ws` se incluyó en la auditoría `--omit=dev` por una dependencia opcional de Node. Vite, concurrently y los paquetes de construcción son dependencias de desarrollo; ZXing se incorpora al recurso JavaScript que se entrega al navegador. La auditoría de producción de npm no sustituye la auditoría completa.

La versión `@zxing/browser` 0.2.1 exige `@zxing/library` 0.23, que declara Node 24 o superior. Se fijó el adaptador 0.1.5, compatible con la librería 0.21.3 y Node 22. Se verifican tanto una decodificación QR como la consulta única desde el escáner; queda por validar la cámara en los dispositivos reales.

Las auditorías finales Composer y npm se ejecutaron con los archivos bloqueados y no encontraron avisos. Las auditorías reflejan los avisos disponibles al momento de la ejecución y deben repetirse durante el despliegue.

## Validación

- La suite PHP completa pasó con 348 pruebas y 1.339 aserciones; la línea base tenía 348 y 1.394. No se modificaron pruebas PHP. En las mismas 13 pruebas de comandos, la versión anterior contabiliza 111 aserciones y la nueva 56: la diferencia de 55 coincide con el total y procede del cambio de Laravel desde expectativas de Mockery a sus capturas propias de salida. Las expectativas de comportamiento existentes permanecen y ambas ejecuciones pasan.
- Las pruebas MariaDB cubrieron el flujo HTTP con 31 aserciones y los escenarios concurrentes de recepción, pagos, entregas, tokens y liquidaciones en `kimy_paquetes_test`.
- Las 13 pruebas JavaScript y la compilación pasaron con Node 22.23.5 y npm 10.9.9; la instalación npm se verificó con `--engine-strict`.
- Composer generó finalmente el autoload optimizado y `check-platform-reqs` pasó con PHP 8.4.28. En Windows se observó una espera prolongada durante la primera generación; para ejecutar la suite completa se usó temporalmente autoload no optimizado y después se generó el optimizado para la verificación adicional.
