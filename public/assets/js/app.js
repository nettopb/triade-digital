'use strict';
const busca=document.querySelector('#busca');
if(busca) busca.addEventListener('input',()=>{document.querySelectorAll('#alunos tbody tr').forEach(row=>{row.hidden=!row.textContent.toLowerCase().includes(busca.value.toLowerCase());});});
const chamada=document.querySelector('#chamada');
if(chamada) chamada.addEventListener('submit',event=>{event.preventDefault();const items=[...chamada.querySelectorAll('input[type=checkbox]')];const presentes=items.filter(x=>x.checked).length;document.querySelector('#resultado').textContent='Simulação: '+presentes+' presentes, '+(items.length-presentes)+' ausentes. Nada foi gravado.';});
