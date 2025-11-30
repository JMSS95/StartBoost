<!-- Modal Editar Compras por Artigo -->
<div class="modal modal-blur fade" id="modal-editar-compras-artigo" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Compra por Artigo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-editar-compras-artigo">
        <div class="modal-body">
          <input type="hidden" id="edit-compra-artigo-id" name="id">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Artigo</label>
              <input type="text" class="form-control" id="edit-compra-artigo-artigo" name="Artigo" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">descrição</label>
              <input type="text" class="form-control" id="edit-compra-artigo-descricao" name="Descricao">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Total Compras</label>
              <input type="number" class="form-control" id="edit-compra-artigo-total" name="TotalCompras" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Total Homlogo</label>
              <input type="number" class="form-control" id="edit-compra-artigo-homologo" name="TotalComprasHomologas" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Variao (%)</label>
              <input type="number" class="form-control" id="edit-compra-artigo-variacao" name="VariacaoCompras" step="0.01">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar alteraões</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Editar Compras por Fornecedor -->
<div class="modal modal-blur fade" id="modal-editar-compras-fornecedor" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Compra por Fornecedor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-editar-compras-fornecedor">
        <div class="modal-body">
          <input type="hidden" id="edit-compra-fornecedor-id" name="id">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Fornecedor</label>
              <input type="text" class="form-control" id="edit-compra-fornecedor-fornecedor" name="Fornecedor" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nome</label>
              <input type="text" class="form-control" id="edit-compra-fornecedor-nome" name="Nome">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Volume Lquido</label>
              <input type="number" class="form-control" id="edit-compra-fornecedor-volume" name="VolumeLiquidoCompras" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Volume Homlogo</label>
              <input type="number" class="form-control" id="edit-compra-fornecedor-homologo" name="VolumeLiquidoComprasHomologo" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Variao (%)</label>
              <input type="number" class="form-control" id="edit-compra-fornecedor-variacao" name="Variacao" step="0.01">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar alteraões</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Editar Compras por Perodo -->
<div class="modal modal-blur fade" id="modal-editar-compras-período" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Compra por Perodo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-editar-compras-período">
        <div class="modal-body">
          <input type="hidden" id="edit-compra-período-id" name="id">
          <div class="row">
            <div class="col-md-12 mb-3">
              <label class="form-label">Ms</label>
              <select class="form-select" id="edit-compra-período-mes" name="Mes" required>
                <option value="janeiro">Janeiro</option>
                <option value="fevereiro">Fevereiro</option>
                <option value="maro">Maro</option>
                <option value="abril">Abril</option>
                <option value="maio">Maio</option>
                <option value="junho">Junho</option>
                <option value="julho">Julho</option>
                <option value="agosto">Agosto</option>
                <option value="setembro">Setembro</option>
                <option value="outubro">Outubro</option>
                <option value="novembro">Novembro</option>
                <option value="dezembro">Dezembro</option>
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Volume Lquido</label>
              <input type="number" class="form-control" id="edit-compra-período-volume" name="VolumeLiquidoCompras" step="0.01">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Volume Corrente</label>
              <input type="number" class="form-control" id="edit-compra-período-corrente" name="VolumeLiquidoComprasCorrente" step="0.01">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Volume Homlogo</label>
              <input type="number" class="form-control" id="edit-compra-período-homologo" name="VolumeLiquidoComprasHomologo" step="0.01">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Volume Corrente Homlogo</label>
              <input type="number" class="form-control" id="edit-compra-período-corrente-homologo" name="VolumeLiquidoComprasCorrenteHomologo" step="0.01">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar alteraões</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Editar Vendas por Artigo -->
<div class="modal modal-blur fade" id="modal-editar-vendas-artigo" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Venda por Artigo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-editar-vendas-artigo">
        <div class="modal-body">
          <input type="hidden" id="edit-venda-artigo-id" name="id">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Artigo</label>
              <input type="text" class="form-control" id="edit-venda-artigo-artigo" name="Artigo" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">descrição</label>
              <input type="text" class="form-control" id="edit-venda-artigo-descricao" name="Descricao">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Total Vendas</label>
              <input type="number" class="form-control" id="edit-venda-artigo-total" name="TotalVendas" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Total Homlogo</label>
              <input type="number" class="form-control" id="edit-venda-artigo-homologo" name="TotalVendasHomologas" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Variao Vendas (%)</label>
              <input type="number" class="form-control" id="edit-venda-artigo-variacao-vendas" name="VariacaoVendas" step="0.01">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Margem</label>
              <input type="number" class="form-control" id="edit-venda-artigo-margem" name="Margem" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Margem Homloga</label>
              <input type="number" class="form-control" id="edit-venda-artigo-margem-homologa" name="MargemHomologa" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Variao Margem (%)</label>
              <input type="number" class="form-control" id="edit-venda-artigo-variacao-margem" name="VariacaoMargem" step="0.01">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar alteraões</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Editar Vendas por Cliente -->
<div class="modal modal-blur fade" id="modal-editar-vendas-cliente" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Venda por Cliente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-editar-vendas-cliente">
        <div class="modal-body">
          <input type="hidden" id="edit-venda-cliente-id" name="id">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Cliente</label>
              <input type="text" class="form-control" id="edit-venda-cliente-cliente" name="Cliente" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nome</label>
              <input type="text" class="form-control" id="edit-venda-cliente-nome" name="Nome">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Volume Lquido</label>
              <input type="number" class="form-control" id="edit-venda-cliente-volume" name="VolumeLiquidoVendas" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Volume Homlogo</label>
              <input type="number" class="form-control" id="edit-venda-cliente-homologo" name="VolumeLiquidoVendasHomologo" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Variao (%)</label>
              <input type="number" class="form-control" id="edit-venda-cliente-variacao" name="Variacao" step="0.01">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar alteraões</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Editar Vendas por Perodo -->
<div class="modal modal-blur fade" id="modal-editar-vendas-período" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Venda por Perodo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-editar-vendas-período">
        <div class="modal-body">
          <input type="hidden" id="edit-venda-período-id" name="id">
          <div class="row">
            <div class="col-md-12 mb-3">
              <label class="form-label">Ms</label>
              <select class="form-select" id="edit-venda-período-mes" name="Mes" required>
                <option value="janeiro">Janeiro</option>
                <option value="fevereiro">Fevereiro</option>
                <option value="maro">Maro</option>
                <option value="abril">Abril</option>
                <option value="maio">Maio</option>
                <option value="junho">Junho</option>
                <option value="julho">Julho</option>
                <option value="agosto">Agosto</option>
                <option value="setembro">Setembro</option>
                <option value="outubro">Outubro</option>
                <option value="novembro">Novembro</option>
                <option value="dezembro">Dezembro</option>
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Volume Lquido</label>
              <input type="number" class="form-control" id="edit-venda-período-volume" name="VolumeLiquidoVendas" step="0.01">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Volume Corrente</label>
              <input type="number" class="form-control" id="edit-venda-período-corrente" name="VolumeLiquidoVendasCorrente" step="0.01">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Variao (%)</label>
              <input type="number" class="form-control" id="edit-venda-período-variacao" name="Variacao" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Volume Homlogo</label>
              <input type="number" class="form-control" id="edit-venda-período-homologo" name="VolumeLiquidoVendasHomologo" step="0.01">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Volume Corrente Homlogo</label>
              <input type="number" class="form-control" id="edit-venda-período-corrente-homologo" name="VolumeLiquidoVendasCorrenteHomologo" step="0.01">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar alteraões</button>
        </div>
      </form>
    </div>
  </div>
</div>
