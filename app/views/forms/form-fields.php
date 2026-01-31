<?php
/**
 * Campos reutilizables para formularios
 * Uso: incluir este archivo y llamar a las funciones
 * 
 * Accesibilidad:
 * - Todos los campos tienen labels asociados correctamente
 * - Campos requeridos tienen aria-required="true"
 * - Descripciones vinculadas con aria-describedby
 * - Grupos de radio/checkbox usan fieldset y legend
 */

function campoTexto(string $id, string $label, bool $required = false, string $placeholder = "", string $descripcion = "", string $value = ""): string {
    $req = $required ? '<span class="obligatorio" aria-hidden="true"> *</span>' : '';
    $reqAttr = $required ? 'required aria-required="true"' : '';
    $placeholderAttr = $placeholder ? "placeholder=\"{$placeholder}\"" : '';
    $describedBy = $descripcion ? "aria-describedby=\"{$id}-desc\"" : '';
    $descHtml = $descripcion ? "<p id=\"{$id}-desc\" class=\"campo-descripcion\">{$descripcion}</p>" : '';
    $valueAttr = $value ? 'value="' . htmlspecialchars($value) . '"' : '';
    
    return <<<HTML
    <div class="pregunta">
        <label for="{$id}">
            <span class="tituloPregunta">{$label}{$req}</span>
        </label>
        {$descHtml}
        <input type="text" {$reqAttr} id="{$id}" name="{$id}" {$placeholderAttr} {$describedBy} {$valueAttr} autocomplete="off" />
    </div>
    HTML;
}

function campoEmail(string $id, string $label, bool $required = false, string $descripcion = "", string $value = ""): string {
    $req = $required ? '<span class="obligatorio" aria-hidden="true"> *</span>' : '';
    $reqAttr = $required ? 'required aria-required="true"' : '';
    $describedBy = $descripcion ? "aria-describedby=\"{$id}-desc\"" : '';
    $descHtml = $descripcion ? "<p id=\"{$id}-desc\" class=\"campo-descripcion\">{$descripcion}</p>" : '';
    $valueAttr = $value ? 'value="' . htmlspecialchars($value) . '"' : '';
    
    return <<<HTML
    <div class="pregunta">
        <label for="{$id}">
            <span class="tituloPregunta">{$label}{$req}</span>
        </label>
        {$descHtml}
        <input type="email" {$reqAttr} id="{$id}" name="{$id}" autocomplete="email" {$describedBy} {$valueAttr} />
    </div>
    HTML;
}

function campoNumero(string $id, string $label, bool $required = false, string $descripcion = "", string $value = ""): string {
    $req = $required ? '<span class="obligatorio" aria-hidden="true"> *</span>' : '';
    $reqAttr = $required ? 'required aria-required="true"' : '';
    $describedBy = $descripcion ? "aria-describedby=\"{$id}-desc\"" : '';
    $descHtml = $descripcion ? "<p id=\"{$id}-desc\" class=\"campo-descripcion\">{$descripcion}</p>" : '';
    $valueAttr = $value ? 'value="' . htmlspecialchars($value) . '"' : '';
    
    return <<<HTML
    <div class="pregunta">
        <label for="{$id}">
            <span class="tituloPregunta">{$label}{$req}</span>
        </label>
        {$descHtml}
        <input type="number" {$reqAttr} id="{$id}" name="{$id}" inputmode="numeric" {$describedBy} {$valueAttr} />
    </div>
    HTML;
}

function campoTelefono(string $id, string $label, bool $required = false, string $descripcion = "", string $value = ""): string {
    $req = $required ? '<span class="obligatorio" aria-hidden="true"> *</span>' : '';
    $reqAttr = $required ? 'required aria-required="true"' : '';
    $describedBy = $descripcion ? "aria-describedby=\"{$id}-desc\"" : '';
    $descHtml = $descripcion ? "<p id=\"{$id}-desc\" class=\"campo-descripcion\">{$descripcion}</p>" : '';
    $valueAttr = $value ? 'value="' . htmlspecialchars($value) . '"' : '';
    
    return <<<HTML
    <div class="pregunta">
        <label for="{$id}">
            <span class="tituloPregunta">{$label}{$req}</span>
        </label>
        {$descHtml}
        <input type="tel" {$reqAttr} id="{$id}" name="{$id}" autocomplete="tel" inputmode="tel" {$describedBy} {$valueAttr} />
    </div>
    HTML;
}

function campoFecha(string $id, string $label, bool $required = false, string $descripcion = "", string $value = ""): string {
    $req = $required ? '<span class="obligatorio" aria-hidden="true"> *</span>' : '';
    $reqAttr = $required ? 'required aria-required="true"' : '';
    $describedBy = $descripcion ? "aria-describedby=\"{$id}-desc\"" : '';
    $descHtml = $descripcion ? "<p id=\"{$id}-desc\" class=\"campo-descripcion\">{$descripcion}</p>" : '';
    $valueAttr = $value ? 'value="' . htmlspecialchars($value) . '"' : '';
    
    return <<<HTML
    <div class="pregunta">
        <label for="{$id}">
            <span class="tituloPregunta">{$label}{$req}</span>
        </label>
        {$descHtml}
        <input type="date" {$reqAttr} name="{$id}" id="{$id}" {$describedBy} {$valueAttr} />
    </div>
    HTML;
}

function campoRadio(string $name, string $label, array $opciones, bool $required = false, string $descripcion = "", string $selected = ""): string {
    $req = $required ? '<span class="obligatorio" aria-hidden="true"> *</span>' : '';
    $reqAttr = $required ? 'required' : '';
    $describedBy = $descripcion ? "aria-describedby=\"{$name}-desc\"" : '';
    $descHtml = $descripcion ? "<p id=\"{$name}-desc\" class=\"campo-descripcion\">{$descripcion}</p>" : '';
    
    $html = <<<HTML
    <fieldset class="pregunta" {$describedBy}>
        <legend class="tituloPregunta">{$label}{$req}</legend>
        {$descHtml}
        <div class="opciones-grupo" role="radiogroup" aria-label="{$label}">
    HTML;
    
    $first = true;
    foreach ($opciones as $value => $texto) {
        $reqInput = ($required && $first) ? $reqAttr : '';
        $first = false;
        $checked = ($selected === $value) ? 'checked' : '';
        $html .= <<<HTML
        <div class="opcion">
            <input id="{$name}_{$value}" type="radio" value="{$value}" name="{$name}" {$reqInput} {$checked} />
            <label for="{$name}_{$value}">{$texto}</label>
        </div>
        HTML;
    }
    
    $html .= '</div></fieldset>';
    return $html;
}

function campoSelect(string $id, string $label, array $opciones, bool $required = false, string $descripcion = "", string $selected = ""): string {
    $req = $required ? '<span class="obligatorio" aria-hidden="true"> *</span>' : '';
    $reqAttr = $required ? 'required aria-required="true"' : '';
    $describedBy = $descripcion ? "aria-describedby=\"{$id}-desc\"" : '';
    $descHtml = $descripcion ? "<p id=\"{$id}-desc\" class=\"campo-descripcion\">{$descripcion}</p>" : '';
    
    $html = <<<HTML
    <div class="pregunta">
        <label for="{$id}">
            <span class="tituloPregunta">{$label}{$req}</span>
        </label>
        {$descHtml}
        <select name="{$id}" id="{$id}" {$reqAttr} {$describedBy}>
            <option value="" disabled selected>Seleccione una opción</option>
    HTML;
    
    foreach ($opciones as $value => $texto) {
        $selectedAttr = ($selected === $value) ? 'selected' : '';
        $html .= "<option value=\"{$value}\" {$selectedAttr}>{$texto}</option>";
    }
    
    $html .= '</select></div>';
    return $html;
}

function campoCheckbox(string $name, string $label, array $opciones, bool $required = false, string $descripcion = "", array $checked = []): string {
    $req = $required ? '<span class="obligatorio" aria-hidden="true"> *</span>' : '';
    $describedBy = $descripcion ? "aria-describedby=\"{$name}-desc\"" : '';
    $descHtml = $descripcion ? "<p id=\"{$name}-desc\" class=\"campo-descripcion\">{$descripcion}</p>" : '';
    
    $html = <<<HTML
    <fieldset class="pregunta" {$describedBy}>
        <legend class="tituloPregunta">{$label}{$req}</legend>
        {$descHtml}
        <div class="opciones-grupo" role="group" aria-label="{$label}">
    HTML;
    
    $first = true;
    foreach ($opciones as $value => $texto) {
        $isChecked = in_array($value, $checked) ? 'checked' : '';
        $reqAttr = ($required && $first) ? 'required' : '';
        $first = false;
        $html .= <<<HTML
        <div class="opcion">
            <input id="{$name}_{$value}" type="checkbox" value="{$value}" name="{$name}[]" {$isChecked} {$reqAttr} />
            <label for="{$name}_{$value}">{$texto}</label>
        </div>
        HTML;
    }
    
    $html .= '</div></fieldset>';
    return $html;
}

function campoTextarea(string $id, string $label, bool $required = false, string $descripcion = "", string $value = ""): string {
    $req = $required ? '<span class="obligatorio" aria-hidden="true"> *</span>' : '';
    $reqAttr = $required ? 'required aria-required="true"' : '';
    $describedBy = $descripcion ? "aria-describedby=\"{$id}-desc\"" : '';
    $descHtml = $descripcion ? "<p id=\"{$id}-desc\" class=\"campo-descripcion\">{$descripcion}</p>" : '';
    $valueEscaped = htmlspecialchars($value);
    
    return <<<HTML
    <div class="pregunta">
        <label for="{$id}">
            <span class="tituloPregunta">{$label}{$req}</span>
        </label>
        {$descHtml}
        <textarea name="{$id}" id="{$id}" rows="3" {$reqAttr} {$describedBy}>{$valueEscaped}</textarea>
    </div>
    HTML;
}

function headerFormulario(string $titulo, string $descripcion = "Completá este formulario."): string {
    return <<<HTML
    <div class="form-header">
        <h1 id="form-title">{$titulo}</h1>
        <p id="form-description">{$descripcion}</p>
        <p class="obligatorio-nota" aria-hidden="true"><span class="obligatorio">*</span> Campo obligatorio</p>
    </div>
    HTML;
}

function botonesFormulario(): string {
    return <<<HTML
    <div class="botones" role="group" aria-label="Acciones del formulario">
        <button id="submit" type="submit">Enviar formulario</button>
        <button id="reset" type="reset">Reiniciar formulario</button>
    </div>
    HTML;
}

