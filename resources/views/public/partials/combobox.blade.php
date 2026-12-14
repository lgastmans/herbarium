{{-- Type-ahead filter bound to a Livewire property; behaviour is in resources/js/combobox.js.
     $options is a list of {id, name}, or null to ask the component for suggestions. --}}
<div class="combobox" wire:ignore x-data="combobox(@js(['model' => $model, 'options' => $options, 'selected' => $selected ?? '']))"
     x-effect="sync()" x-on:click.outside="close()">
    <label class="sr-only" for="filter-{{ $model }}">{{ $label }}</label>
    <input id="filter-{{ $model }}" x-ref="input" type="text" role="combobox" autocomplete="off" aria-autocomplete="list"
           aria-controls="list-{{ $model }}" x-bind:aria-expanded="expanded" placeholder="{{ $placeholder }}"
           x-model="text" x-on:focus="focus()" x-on:input="type()"
           x-on:keydown.down.prevent="move(1)" x-on:keydown.up.prevent="move(-1)"
           x-on:keydown.enter.prevent="pick()" x-on:keydown.escape="close()">
    <button type="button" class="combobox__clear" x-show="clearable" x-cloak x-on:click="clear()" aria-label="Clear {{ $label }} filter">&times;</button>
    <ul id="list-{{ $model }}" class="combobox__list" role="listbox" x-ref="list" x-show="open && matches.length" x-cloak>
        <template x-for="(item, index) in matches" x-bind:key="item.id">
            <li role="option" x-bind:aria-selected="item.id == id" x-bind:class="{ 'is-active': index === active, 'is-selected': item.id == id }"
                x-text="item.name" x-on:mousedown.prevent="choose(item)" x-on:mousemove="active = index"></li>
        </template>
    </ul>
</div>
