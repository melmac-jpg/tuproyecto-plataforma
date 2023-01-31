<div class="rows">
    <div class="row">
        <div class="large-10 columns">
            <strong>Descripción de la intervención</strong>
            <div class="input-field">
                <textarea
                    id="mentoring-description"
                    class="materialize-textarea"
                    <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept']  ? 'readonly' : null %>
                    ><%- typeof description != 'undefined' ?  description : ''%></textarea>
                <label for="mentorign-description"></label>
            </div>
        </div>
        <div class="large-2 columns">
            <button
                class="btn radius add-mentoring-description-session"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>>
                <i class="mdi mdi-plus text-center" ></i>
            </button>
        </div>
    </div>
    <% if(typeof objetivos !== 'undefined' && objetivos) { %>
        <strong>Nombre del Beneficio otorgado</strong><br><br>
        <% _.each(objetivos, function (objetivo, num) { %>
            <p class="gray-dark-text text-md"> <%- num %>. <%- typeof objetivo.descripcion_objetivo_mentoria != 'undefined' ?  objetivo.descripcion_objetivo_mentoria : ''%></p>
            <hr class="gray-dark">
        <% }); %>
    <% } %>
    <strong>Acuerdos/Plan de acción</strong><br><br>
    <div class="row">
        <div class="large-10 columns">
            <input
                type="text"
                id="mentoring-task-session"
                placeholder="Agrega un acuerdo aqui"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>> &nbsp;
        </div>
        <div class="large-2 columns">
            <button
                class="btn radius add-mentoring-task-session"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>>
                <i class="mdi mdi-plus text-center" ></i>
            </button>
        </div>
    </div>
    <div class="row">
        <ul id="mentoring-task-session-list">
        </ul>
    </div>

    <strong>Informacion del emprendimiento</strong><br>
    <label
        id="helpBlock"
        class="help-block"
        for="mentoring-tags-title">
        Indique mínimo el número de empleados y ventas promedio mensuales para<br> cada sesión.
    </label>
    <div class="row">
        <div class="large-5 columns">
            <input
                type="text"
                id="mentoring-tags-title"
                placeholder="Agrega un titulo aqui"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>> &nbsp;
        </div>
        <div class="large-5 columns">
            <input
                type="number"
                id="mentoring-tags-value"
                placeholder="Agrega un valor aqui"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>> &nbsp;
        </div>
        <div class="large-2 columns">
            <button
                class="btn radius add-mentoring-tags-session"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>>
                <i class="mdi mdi-plus text-center" ></i>
            </button>
        </div>
    </div>
    <div class="row">
        <ul id="mentoring-tags-session-list">
        </ul>
    </div>
    <strong>Observaciones</strong><br><br>
    <div class="row">
        <div class="large-10 columns">
            <textarea
                id="mentoring-objetive-general"
                placeholder="Agrega tus observaciones aquí"
                rows="2" class="materialize-textarea validate"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'readonly' : null %>><%- !_.isEmpty(general_objetive) ? general_objetive : '' %></textarea> &nbsp;
        </div>
        <div class="large-2 columns">
            <button
                class="btn radius add-mentoring-objetive-general-session"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>>
                <i class="mdi mdi-plus text-center" ></i>
            </button>
        </div>
    </div>

    <strong>Duración de la sesión</strong><br><br>
    <div class="row">
        <div class="large-5 columns">
            <label for="mentoring-duration-minutes-value">Horas</label>
            <input
                value="<%- !_.isEmpty(duration_mentoring_hour) ? duration_mentoring_hour : '' %>"
                min="0"
                max="99"
                type="number"
                id="mentoring-duration-hour-value"
                placeholder="Horas"
                <%- finished || estado === window._tp.getState['closed']
                    || estado === window._tp.getState['pending_accept']
                    ? 'disabled' : null 

                %>

                <%- (typeof mentor !== 'undefined' && mentor && !owner ) ?  null : 'disabled'
                %>
        
            > &nbsp;
        </div>
        <div class="large-5 columns">
            <label for="mentoring-duration-minutes-value">Minutos</label>
            <input
                value="<%- !_.isEmpty(duration_mentoring_minutes) ? duration_mentoring_minutes : '' %>"
                min="0"
                max="59"
                type="number"
                id="mentoring-duration-minutes-value"
                placeholder="Minutos"
                <%- finished || estado === window._tp.getState['closed']
                    || estado === window._tp.getState['pending_accept']
                    ? 'disabled' : null
                %>
                <%- (typeof mentor !== 'undefined' && mentor && !owner ) ?  null : 'disabled'
                %>
            > &nbsp;
        </div>
        <div class="large-2 columns">
            <button
                class="btn radius add-mentoring-duration-session"
                <%- finished || estado === window._tp.getState['closed']
                    || estado === window._tp.getState['pending_accept']
                    ? 'disabled' : null
                %>
                <%- (typeof mentor !== 'undefined' && mentor && !owner ) ?  null : 'disabled'
                %>
            >
                <i class="mdi mdi-plus text-center" ></i>
            </button>
        </div>
    </div>

    <div class="row">
        <div class="large-10 columns">
            <strong>Fase del Proceso</strong>
            <div class="input-field">
                <select
                    id="mentoring-phase"
                    class="validate"
                    <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept']  ? 'readonly' : null %>
                    >
                    <option value="" <%- phase.length ? '' : 'selected' %>> Selecciona</option>
                    <option value="promoción" <%- (phase.length && phase === 'promoción') ? 'selected' : '' %>>Promoción</option>
                    <option
                        value="orientación"
                        <%- (phase.length && phase === 'orientación') ? 'selected' : '' %>>Orientación
                    </option>
                    <option
                        value="diagnóstico"
                        <%- (phase.length && phase === 'diagnóstico') ? 'selected' : '' %>>Diagnóstico
                    </option>
                    <option
                        value="seguimiento"
                        <%- (phase.length && phase === 'seguimiento') ? 'selected' : '' %>>Seguimiento
                    </option>
                    <option
                        value="prestación de servicio"
                        <%- (phase.length && phase === 'prestación de servicio') ? 'selected' : '' %>>Prestación de servicio
                    </option>
                </select>
            <label for="mentoring-phase"></label>
            </div>
        </div>
        <div class="large-2 columns">
            <button
                class="btn radius add-mentoring-phase-session"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>>
                <i class="mdi mdi-plus text-center" ></i>
            </button>
        </div>
    </div>
    <div class="row" id="field-diagnosis" style="display:  <%- (phase.length && phase === 'diagnóstico') ? 'block' : 'none' %>" >
        <div class="large-10 columns">
            <strong>Diagnóstico</strong>
            <div class="input-field">
                <select
                    id="mentoring-diagnosis"
                    class="validate"
                    <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept']  ? 'readonly' : null %>
                    >
                    <option value="" <%- diagnosis.length ? '' : 'selected' %>> Selecciona</option>
                    <option
                        value="Contexto del emprendimiento"
                        <%- (diagnosis.length && diagnosis === 'Contexto del emprendimiento') ? 'selected' : '' %>>Contexto del emprendimiento
                    </option>
                    <option
                        value="Brechas identifica"
                        <%- (diagnosis.length && diagnosis === 'Brechas identifica') ? 'selected' : '' %>>Brechas identificadas
                    </option>
                    <option
                        value="Brechas priorizadas"
                        <%- (diagnosis.length && diagnosis === 'Brechas priorizadas') ? 'selected' : '' %>>Brechas priorizadas
                    </option>
                    <option
                        value="Aspectos adicionales"
                        <%- (diagnosis.length && diagnosis === 'Aspectos adicionales') ? 'selected' : '' %>>Aspectos adicionales
                    </option>
                </select>
            <label for="mentoring-diagnosis"></label>
            </div>
        </div>
        <div class="large-2 columns">
            <button
                class="btn radius add-mentoring-diagnosis-session"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>>
                <i class="mdi mdi-plus text-center" ></i>
            </button>
        </div>
    </div>

    <div class="row">
        <div class="large-10 columns">
            <strong>¿Se recomienda para la siguiente etapa?</strong>
            <div class="input-field">
                <select
                    id="mentoring-recommends"
                    class="validate"
                    <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept']  ? 'readonly' : null %>
                    >
                    <option value="" <%- recommends.length ? '' : 'selected' %>> Selecciona</option>
                    <option
                        value="Finalizó y se propone siguiente etapa"
                        <%- (recommends.length && recommends === 'Finalizó y se propone siguiente etapa') ? 'selected' : '' %>>Finalizó y se propone siguiente etapa
                    </option>
                    <option
                        value="Finalizó, pero no continua"
                        <%- (recommends.length && recommends === 'Finalizó, pero no continua') ? 'selected' : '' %>>Finalizó, pero no continua
                    </option>
                    <option
                        value="No finalizó"
                        <%- (recommends.length && recommends === 'No finalizó') ? 'selected' : '' %>>No finalizó
                    </option>
                    <option
                        value="Redireccionado"
                        <%- (recommends.length && recommends === 'Redireccionado') ? 'selected' : '' %>>Redireccionado
                    </option>
                    <option
                        value="Otro"
                        <%- (recommends.length && recommends === 'Otro') ? 'selected' : '' %>>Otro
                    </option>
                    <option
                        value="En acompañamiento"
                        <%- (recommends.length && recommends === 'En acompañamiento') ? 'selected' : '' %>>En acompañamiento
                    </option>
                </select>
            <label for="mentoring-recommends"></label>
            </div>
        </div>
        <div class="large-2 columns">
            <button
                class="btn radius add-mentoring-recommends-session"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>>
                <i class="mdi mdi-plus text-center" ></i>
            </button>
        </div>
    </div>

    <div class="row">
        <div class="large-10 columns">
            <strong>Seguimiento</strong>
            <div class="input-field">
                <textarea
                    id="mentoring-tracing"
                    class="materialize-textarea"
                    maxlength="255"
                    <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept']  ? 'readonly' : null %>
                    max="255"
                    ><%- typeof tracing != 'undefined' ?  tracing : '' %></textarea>
                <label for="mentorign-tracing"></label>
            </div>
        </div>
        <div class="large-2 columns">
            <button
                class="btn radius add-mentoring-tracing-session"
                <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept'] ? 'disabled' : null %>>
                <i class="mdi mdi-plus text-center" ></i>
            </button>
        </div>
    </div>

    <div class="row">
        <div class="large-10 columns">
            <strong>Asignación de VOUCHER</strong>
            <div class="input-field">
                <input
                    id="add-mentoring-assigvoucher-session"
                    type="checkbox"
                    <%- assigvoucher ? 'checked' : '' %>
                    <%- finished || estado === window._tp.getState['closed'] || estado === window._tp.getState['pending_accept']  ? 'disabled' : null %>
                    />
                <label for="add-mentoring-assigvoucher-session">¿Sugerir Voucher?</label>
            </div>
        </div>
    </div>
</div>