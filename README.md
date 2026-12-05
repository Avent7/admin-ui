# avent7/admin-ui

Layout de admin (sidebar recolhível, topbar, dark mode, cor de marca) + componentes Blade `<x-ui.*>`.
Stack: Blade, Tailwind 3, Alpine 3, Font Awesome. PHP 7.3+ / Laravel 8+.

## Instalar

Pelo GitHub (sem Packagist), no projeto:

```bash
composer config repositories.admin-ui vcs https://github.com/Avent7/admin-ui
composer require avent7/admin-ui:^0.1     # com a tag v0.1.0
composer require avent7/admin-ui:dev-main # sem tag, direto da branch main
php artisan admin-ui:install              # publica config/admin-ui.php + public/vendor/admin-ui/admin-ui.css
```

Desenvolvimento local (pasta ao lado do projeto, com symlink):

```bash
composer config repositories.admin-ui path ../admin-ui
composer require avent7/admin-ui:@dev
```

Para lançar uma versão: `git tag v0.1.1 && git push origin v0.1.1`.

### Problemas comuns

- **"The `url` supplied for the path (...) repository does not exist":** sobrou uma entrada `path` antiga no `composer.json`. Veja com `composer config repositories` e remova com `composer config --unset repositories.NOME`.
- **"Could not find a version matching ^0.1":** a tag ainda não existe. Use `dev-main` ou envie a tag.
- **Componentes `<x-ui.*>` não encontrados:** rode `php artisan view:clear` e confira se o projeto não tem outro `resources/views/components/ui` incompleto (o do projeto tem prioridade sobre o do pacote).
- **Layout sem estilo:** rode `php artisan admin-ui:install` (publica o CSS) ou aponte `css` para o seu build.

## Usar

```blade
@extends('admin-ui::layouts.app')

@section('title', 'Usuários')

@section('content')
    <x-ui.card title="Usuários" flush>
        <x-ui.list-header :create="route('users.create')" :index="route('users.index')" />
        <x-ui.table>
            <x-slot name="head">
                <x-ui.list-th id="name" :url="route('users.index')">Nome</x-ui.list-th>
                <th></th>
            </x-slot>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td class="flex justify-end">
                        <x-ui.row-edit route="users.edit" :id="$user->id" />
                        <x-ui.row-remove route="users.destroy" :id="$user->id" />
                    </td>
                </tr>
            @endforeach
        </x-ui.table>
        {{ $users->links('admin-ui::pagination') }}
    </x-ui.card>
    <x-ui.modal-confirm />
@endsection
```

Seções do layout: `title`, `content`, `content_header`, `css`, `js`, `header_extra`, `sidebar_footer` (e `@push('css'|'js')`).

## Configurar (`config/admin-ui.php`)

Nome, `brand_color`, logo, favicon, menu, nomes de rota (dashboard, profile, logout, lang_switch), idiomas, assets.
Para valores dinâmicos (menu por permissão, cor por empresa), use closures no `AppServiceProvider::boot()`:

```php
use Avent7\AdminUi\Facades\AdminUi;

AdminUi::menu(function () {
    return [
        ['type' => 'text', 'name' => 'Cadastros'],
        ['type' => 'link', 'name' => 'Usuários', 'url' => route('users.index'), 'icon' => 'fa-users'],
    ];
});
AdminUi::brandColor(function () { return optional(auth()->user()->company)->primary_color; });
AdminUi::set('user_avatar', function () { return auth()->user()->avatar_url; });
```

## Componentes

`btn`, `btn-icon`, `card`, `table`, `field`, `input`, `select`, `textarea`, `color`, `badge`, `status`, `stat`, `alert`,
`modal-confirm`, `lang-switch`, `form-alert` (flashes `alert-success|danger|warning`), `form-errors`,
`list-header`, `list-th`, `row-edit`, `row-remove`. Pagination: `admin-ui::pagination` (ou `'paginator' => true` no config).

`datepicker` (Air Datepicker, carregado via CDN pelo próprio componente).

### Select

`<x-ui.select>` mantém o `<select>` nativo escondido (name, `x-model`, `onchange`, `old()`, `required` e
`disabled` seguem funcionando) e desenha por cima um dropdown estilizado, com busca a partir de 9 opções e
cabeçalhos para `optgroup`. Com `multiple`, fica o select nativo.

O comportamento vem de `admin-ui::partials.ui-scripts`, incluído no layout do pacote antes do Alpine.
**Se o projeto sobrescreveu o layout** (`--tag=admin-ui-views`), inclua no `<head>`, antes do script do Alpine:

```blade
@include('admin-ui::partials.ui-scripts')
```

### Datepicker

```blade
<x-ui.datepicker name="starts_at" :value="old('starts_at', $model->starts_at?->format('d/m/Y H:i'))" />
<x-ui.datepicker name="birthday" :time="false" />          {{-- só data --}}
<x-ui.datepicker name="send_at" min="now" />                {{-- bloqueia o passado --}}
<x-ui.datepicker name="send_at" iso :value="$valorIso" />   {{-- envia aaaa-mm-ddThh:mm --}}
```

O campo mostra `dd/mm/aaaa hh:mm`. Sem `iso`, envia nesse formato; com `iso`, envia o mesmo formato do
`<input type="datetime-local">` (ou `date`, com `:time="false"`), útil para trocar um input nativo sem mexer no backend.
Usa a cor de marca (`--brand-rgb`) e tem modo escuro.

Override: criar `resources/views/components/ui/btn.blade.php` no projeto substitui o do pacote.
Para copiar todos e editar: `php artisan vendor:publish --tag=admin-ui-components`. Layout: `--tag=admin-ui-views`.

## CSS

**Rápido:** o `admin-ui.css` pré-compilado já cobre o layout e todos os componentes. Classes Tailwind novas nas suas telas **não** estão nele.

**Build próprio (recomendado quando as telas usam classes novas):**

```js
// tailwind.config.js
module.exports = {
  presets: [require('./vendor/avent7/admin-ui/tailwind.preset.js')],
  content: [
    './resources/views/**/*.blade.php',
    ...require('./vendor/avent7/admin-ui/tailwind.content.js'),
  ],
}
```

`php artisan vendor:publish --tag=admin-ui-css` copia `resources/css/admin-ui.css` (diretivas `@tailwind` + scrollbar/FullCalendar) para compilar com Mix/Vite.
Depois: `AdminUi::set('css', function () { return mix('css/admin-ui.css'); });`

Recompilar o CSS do pacote após mudar classes nas views dele: `npm i && npm run build`.

## Traduções

Os textos do pacote usam o português como chave; `resources/lang/en.json` traz o inglês. Outros idiomas: adicione as chaves no `lang/xx.json` do projeto.

## Licença

MIT.

## Trocar um admin existente (encore/laravel-admin, AdminLTE etc.)

1. Inventário: telas, guard/auth, permissões, menu.
2. `composer remove <pacote-admin>`; apagar config, provider, rotas, `public/vendor/<admin>` e a pasta de controllers do pacote.
3. Instalar este pacote e configurar menu/rotas.
4. Reescrever tela por tela em Blade (molde: listagem = `list-header` + `table` + `pagination`; formulário = `card` + `field` + `input`).
5. Migrar auth/permissões (ex.: Spatie) antes de apagar as tabelas do admin antigo.
