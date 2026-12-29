<!DOCTYPE html>
<html lang="pt-br" data-theme="helpdesk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-base-100">
    @auth
    <nav class="navbar w-full bg-base-100 border-b border-base-content/10 sticky top-0 z-30">
        <div class="navbar-start">
            <label for="my-drawer-4" aria-label="open sidebar" class="btn btn-square btn-ghost drawer-button text-ink-muted">
                <x-heroicon-o-bars-3 class="my-1.5 inline-block size-5" />
            </label>
            <div class="text-xl">
                <a href="{{ route('home') }}" class="px-4 font-semibold flex items-center gap-2">
                    <x-logo class="size-8" />
                    <span>Help<span class="text-primary font-medium tracking-widest">Desk</span></span>
                </a>
            </div>
        </div>

        <div class="navbar-end">
            <div class="mr-5">
                <x-notification-bell />
            </div>
            <div class="dropdown dropdown-hover dropdown-bottom dropdown-end btn btn-ghost btn-circle">
                <div class="avatar avatar-placeholder cursor-pointer">
                    <div tabindex="0" role="button" class="bg-primary text-primary-content w-8 rounded-full m-1">
                        <span class="text-xs font-medium">{{ auth()->user()->initial() }}</span>
                    </div>
                    <ul tabindex="-1" class="dropdown-content menu bg-base-100 border border-base-content/10 rounded-box shadow-lg z-1 w-30 p-2">
                        <form method="POST" action="{{ route('logout') }}" class="">
                            <li class="">
                                @csrf
                                <button type="submit" class="flex flex-row">
                                    <x-heroicon-o-arrow-left-end-on-rectangle class="size-4" />
                                    Sair
                                </button>
                            </li>
                        </form>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="drawer lg:drawer-open">
        <input id="my-drawer-4" type="checkbox" class="drawer-toggle inline" />
        <div class="drawer-content">
            @include('partials.page')
        </div>

        <div class="drawer-side is-drawer-close:overflow-visible">
            <label for="my-drawer-4" aria-label="close sidebar" class="drawer-overlay"></label>
            <div class="flex min-h-full flex-col items-start bg-base-200 border-r border-base-content/10 is-drawer-close:w-14 is-drawer-open:w-64">
                <!-- Sidebar content here -->
                <ul class="menu w-full grow text-ink-muted gap-1">
                    <li>
                        <a
                            href="{{ route('home') }}"
                            @class(['menu-active'=> request()->routeIs('home')])
                            class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                            data-tip="Página inicial"
                            title="Página inicial"
                            >
                            <x-heroicon-o-home class="my-1.5 inline-block size-5 shrink-0" />
                            <span class="is-drawer-close:hidden">Página inicial</span>
                        </a>
                    </li>

                    <li>
                        <a
                            href="{{ route('ticket.new') }}"
                            @class(['menu-active'=> request()->routeIs('ticket.new')])
                            class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                            data-tip="Novo chamado"
                            title="Novo chamado"
                            >
                            <x-heroicon-o-plus-circle class="my-1.5 inline-block size-5 shrink-0" />
                            <span class="is-drawer-close:hidden">Novo chamado</span>
                        </a>
                    </li>

                    <li>
                        <a
                            href="{{ route('ticket.list', ['situacao' => 'ativos']) }}"
                            @class(['menu-active'=> request()->fullUrlIs(route('ticket.list') . '?situacao=ativos')])
                            class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                            data-tip="Chamados em aberto"
                            title="Chamados em aberto"
                            >
                            <x-heroicon-o-chat-bubble-bottom-center class="my-1.5 inline-block size-5 shrink-0" />
                            <span class="is-drawer-close:hidden">Chamados em aberto</span>
                        </a>
                    </li>

                    <li>
                        <a
                            href="{{ route('ticket.list') }}"
                            @class(['menu-active'=> request()->routeIs('ticket.list') && !request()->has('situacao')])
                            class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                            data-tip="Histórico de chamados"
                            title="Histórico de chamados"
                            >
                            <x-heroicon-o-archive-box class="my-1.5 inline-block size-5 shrink-0" />
                            <span class="is-drawer-close:hidden">Histórico de chamados</span>
                        </a>
                    </li>

                    @if(auth()->user()->position->value == 'admin')
                        <li class="menu-title px-2 py-0 is-drawer-close:px-1">
                            <div class="divider my-1 text-xs text-ink-muted is-drawer-close:gap-0">
                                <span class="is-drawer-close:hidden">Administrador</span>
                            </div>
                        </li>

                        <li>
                            <a
                                href="{{ route('user.list') }}"
                                @class(['menu-active'=> request()->routeIs('user.*')])
                                class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                                data-tip="Gerenciar usuários"
                                title="Gerenciar usuários"
                            >
                                <x-heroicon-o-users class="my-1.5 inline-block size-5 shrink-0" />
                                <span class="is-drawer-close:hidden">Gerenciar usuários</span>
                            </a>
                        </li>

                        <li>
                            <a
                                href="{{ route('category.list') }}"
                                @class(['menu-active'=> request()->routeIs('category.*')])
                                class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                                data-tip="Gerenciar categorias"
                                title="Gerenciar categorias"
                            >
                                <x-heroicon-o-tag class="my-1.5 inline-block size-5 shrink-0" />
                                <span class="is-drawer-close:hidden">Gerenciar categorias</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
    @else
    <nav class="navbar w-full bg-base-100 border-b border-base-content/10">
        <div class="text-xl">
            <a href="{{ route('home') }}" class="px-4 font-semibold flex items-center gap-2">
                <x-logo class="size-8" />
                <span>Help<span class="text-primary font-medium tracking-widest">Desk</span></span>
            </a>
        </div>
    </nav>
    @include('partials.page')
    @endauth
</body>

</html>