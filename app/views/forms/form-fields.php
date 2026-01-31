<?php
/**
 * Campos reutilizables para formularios
 * Uso: incluir este archivo y llamar a las funciones
 */

function campoTexto(string $id, string $label, bool $required = false, string $placeholder = "Tu respuesta"): string {
    $req = $required ? '<span class="obligatorio"> *</span>' : '';
    $reqAttr = $required ? 'required' : '';
    return <<<HTML
    <section class="pregunta">
        <label id="{$id}-label" for="{$id}">
            <div class="tituloPregunta">{$label}{$req}</div>
            <input type="text" {$reqAttr} id="{$id}" name="{$id}" placeholder="{$placeholder}" />
        </label>
    </section>
    HTML;
}

function campoEmail(string $id, string $label, bool $required = false): string {
    $req = $required ? '<span class="obligatorio"> *</span>' : '';
    $reqAttr = $required ? 'required' : '';
    return <<<HTML
    <section class="pregunta">
        <label id="{$id}-label" for="{$id}">
            <div class="tituloPregunta">{$label}{$req}</div>
            <input type="email" {$reqAttr} id="{$id}" name="{$id}" placeholder="Tu respuesta" />
        </label>
    </section>
    HTML;
}

function campoNumero(string $id, string $label, bool $required = false): string {
    $req = $required ? '<span class="obligatorio"> *</span>' : '';
    $reqAttr = $required ? 'required' : '';
    return <<<HTML
    <section class="pregunta">
        <label id="{$id}-label" for="{$id}">
            <div class="tituloPregunta">{$label}{$req}</div>
            <input type="number" {$reqAttr} id="{$id}" name="{$id}" placeholder="Tu respuesta" />
        </label>
    </section>
    HTML;
}

function campoFecha(string $id, string $label, bool $required = false): string {
    $req = $required ? '<span class="obligatorio"> *</span>' : '';
    $reqAttr = $required ? 'required' : '';
    return <<<HTML
    <section class="pregunta">
        <div class="tituloPregunta">{$label}{$req}</div>
        <input type="date" {$reqAttr} name="{$id}" id="{$id}" />
    </section>
    HTML;
}

function campoRadio(string $name, string $label, array $opciones, bool $required = false): string {
    $req = $required ? '<span class="obligatorio"> *</span>' : '';
    $html = <<<HTML
    <section class="pregunta">
        <div class="tituloPregunta">{$label}{$req}</div>
    HTML;
    
    foreach ($opciones as $value => $texto) {
        $html .= <<<HTML
        <div class="margin">
            <label for="{$name}_{$value}">
                <input id="{$name}_{$value}" type="radio" value="{$value}" name="{$name}" />
                {$texto}
            </label>
        </div>
        HTML;
    }
    
    $html .= '</section>';
    return $html;
}

function campoSelect(string $id, string $label, array $opciones, bool $required = false): string {
    $req = $required ? '<span class="obligatorio"> *</span>' : '';
    $reqAttr = $required ? 'required' : '';
    
    $html = <<<HTML
    <section class="pregunta">
        <div class="tituloPregunta">{$label}{$req}</div>
        <select name="{$id}" id="{$id}" {$reqAttr}>
            <option value="" disabled selected>Seleccione una opción</option>
    HTML;
    
    foreach ($opciones as $value => $texto) {
        $html .= "<option value=\"{$value}\">{$texto}</option>";
    }
    
    $html .= '</select></section>';
    return $html;
}

function campoCheckbox(string $name, string $label, array $opciones): string {
    $html = <<<HTML
    <section class="pregunta">
        <div class="tituloPregunta">{$label}</div>
    HTML;
    
    foreach ($opciones as $value => $texto) {
        $html .= <<<HTML
        <div class="margin">
            <label for="{$name}_{$value}">
                <input id="{$name}_{$value}" type="checkbox" value="{$value}" name="{$name}[]" />
                {$texto}
            </label>
        </div>
        HTML;
    }
    
    $html .= '</section>';
    return $html;
}

function campoTextarea(string $id, string $label, bool $required = false): string {
    $req = $required ? '<span class="obligatorio"> *</span>' : '';
    $reqAttr = $required ? 'required' : '';
    return <<<HTML
    <section class="pregunta">
        <div class="tituloPregunta">{$label}{$req}</div>
        <textarea name="{$id}" id="{$id}" rows="1" placeholder="Tu respuesta" {$reqAttr}></textarea>
    </section>
    HTML;
}

function headerFormulario(string $titulo, string $descripcion = "Completá este formulario."): string {
    return <<<HTML
    <section class="pregunta">
        <h1 id="title">{$titulo}</h1>
        <p id="description">{$descripcion}</p>
        <p id="obligatorio">*Obligatorio</p>
    </section>
    HTML;
}

function botonesFormulario(): string {
    return <<<HTML
    <section class="botones">
        <button id="submit" type="submit">Enviar</button>
        <button id="reset" type="reset">Reiniciar formulario</button>
    </section>
    HTML;
}
