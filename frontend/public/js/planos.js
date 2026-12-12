import { criarPessoasApi } from './api.js';
const api = criarPessoasApi({recurso:'planos'});
const form = document.querySelector('#form-plano');
const lista = document.querySelector('#lista-planos');
const msg = document.querySelector('#mensagem-plano');
const cancelar = document.querySelector('#cancelar-plano');
let id = null;
function limpar(){ id=null; form.reset(); cancelar.hidden=true; }
function erro(e){ msg.textContent=Object.values(e.fields || {}).join(' ') || e.message; }
async function atualizar(){
  const dados=await api.listar(); lista.replaceChildren();
  for(const plano of dados){
    const tr=document.createElement('tr');
    for(const valor of [plano.nome,plano.velocidade,plano.upload,Number(plano.mensalidade).toLocaleString('pt-BR',{style:'currency',currency:'BRL'}),plano.status]){
      const td=document.createElement('td'); td.textContent=valor; tr.append(td);
    }
    const td=document.createElement('td');
    for(const [rotulo,acao] of [['Editar',()=>{id=plano.id; for(const campo of ['nome','velocidade','upload','mensalidade','status']) form.elements.namedItem(campo).value=plano[campo]; cancelar.hidden=false; form.scrollIntoView({behavior:'smooth'});}],['Excluir',async()=>{if(!confirm('Excluir este plano?'))return; try{await api.remover(plano.id); if(id===plano.id)limpar(); await atualizar(); msg.textContent='Plano excluído.';}catch(e){erro(e);}}]]){
      const b=document.createElement('button'); b.type='button'; b.className='botao-acao'; b.textContent=rotulo; b.addEventListener('click',acao); td.append(b);
    }
    tr.append(td); lista.append(tr);
  }
}
form.addEventListener('submit',async e=>{e.preventDefault(); const dados=Object.fromEntries(new FormData(form)); dados.nome=dados.nome.trim(); if(dados.nome.length<3){msg.textContent='Nome deve ter pelo menos 3 caracteres.';return;} const b=form.querySelector('[type=submit]'); b.disabled=true; try{if(id===null)await api.criar(dados);else await api.atualizar(id,dados); limpar(); await atualizar(); msg.textContent='Plano salvo com sucesso.';}catch(e){erro(e);}finally{b.disabled=false;}});
cancelar.addEventListener('click',limpar);
atualizar().catch(erro);
