<div class="modal-confirm" id="confirmModal" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle" aria-describedby="confirmModalBody" hidden>
    <div class="modal-confirm__backdrop" data-confirm-dismiss></div>
    <div class="modal-confirm__panel">
        <div class="modal-confirm__icon" id="confirmModalIcon" aria-hidden="true">
            <i data-lucide="trash-2" style="width:22px;height:22px;"></i>
        </div>
        <h3 class="modal-confirm__title" id="confirmModalTitle">¿Confirmar acción?</h3>
        <p class="modal-confirm__body" id="confirmModalBody">Esta acción no se puede deshacer.</p>
        <div class="modal-confirm__actions">
            <button type="button" class="btn btn-outline-secondary" data-confirm-dismiss>Cancelar</button>
            <button type="button" class="btn btn-primary" id="confirmModalAccept">Confirmar</button>
        </div>
    </div>
</div>
