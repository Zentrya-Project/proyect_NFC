<section class="panel-container">
    <div class="card-panel">
        <div class="panel-header">
            <h2>⚙️ Administración de Ficha de Auxilio</h2>
            <p>Actualiza los datos del adulto mayor asociados a la pulsera NFC en tiempo real.</p>
        </div>

        <form class="form-tutor" action="#" method="POST" enctype="multipart/form-data">
            
            <div class="form-section">
                <h3>1. Datos Generales del Paciente</h3>
                
                <div class="form-group">
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" id="nombre" name="nombre" value="Juan Pérez Gómez" required>
                </div>

                <div class="form-group">
                    <label for="condicion">Diagnóstico / Condición:</label>
                    <input type="text" id="condicion" name="condicion" value="Alzheimer / Demencia Senil" required>
                </div>

                <div class="form-group">
                    <label for="foto">Fotografía Actualizada:</label>
                    <input type="file" id="foto" name="foto" accept="image/*">
                </div>
            </div>

            <div class="form-section">
                <h3>2. Contacto de Emergencia Primario</h3>
                
                <div class="form-group">
                    <label for="tutor_nombre">Nombre del Tutor / Familiar:</label>
                    <input type="text" id="tutor_nombre" name="tutor_nombre" value="Maria Pérez (Hija)" required>
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono Directo de Emergencia:</label>
                    <input type="tel" id="telefono" name="telefono" value="4811521214" required>
                </div>
            </div>

            <div class="form-section">
                <h3>3. Información Médica de Urgencia</h3>
                
                <div class="form-group">
                    <label for="alergias">Alergias a Medicamentos:</label>
                    <input type="text" id="alergias" name="alergias" value="Penicilina">
                </div>

                <div class="form-group">
                    <label for="medicamentos">Medicamentos y Horarios / Dosis:</label>
                    <textarea id="medicamentos" name="medicamentos" rows="3">Enalapril 10mg (Mañanas)</textarea>
                </div>

                <div class="form-group">
                    <label for="indicaciones">Indicaciones Especiales para el Rescatista:</label>
                    <textarea id="indicaciones" name="indicaciones" rows="3">Mantener en un lugar fresco/sombra, hablarle con voz pausada y calmada.</textarea>
                </div>
            </div>

            <button type="submit" class="btn-guardar">💾 Guardar Cambios en la Pulsera</button>
        </form>
    </div>
</section>