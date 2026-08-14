import { CheckCircle2, FileUp, Trash2, UploadCloud } from 'lucide-react';
import { useRef, useState } from 'react';

export default function DocumentUpload({ number, title, description, onFile }: {number:number,title:string,description:string,onFile?:(file:File)=>void}) {
 const [file,setFile]=useState<File>(); const [drag,setDrag]=useState(false); const input=useRef<HTMLInputElement>(null);
 const choose=(f?:File)=>{ if(f){setFile(f);onFile?.(f)} }; const size=(n:number)=>n>1048576?`${(n/1048576).toFixed(2)} MB`:`${Math.ceil(n/1024)} KB`;
 return <section className="upload-card"><div className="step"><i>{number}</i><span className="step-icon"><FileUp/></span></div><h2>{title}</h2><p>{description}</p>{file?<div className="file-chip"><CheckCircle2/><span>{file.name}</span><small>{size(file.size)}</small><button onClick={()=>setFile(undefined)}><Trash2/></button></div>:<div className={'dropzone '+(drag?'drag':'')} onClick={()=>input.current?.click()} onDragOver={e=>{e.preventDefault();setDrag(true)}} onDragLeave={()=>setDrag(false)} onDrop={e=>{e.preventDefault();setDrag(false);choose(e.dataTransfer.files[0])}}><UploadCloud/><strong>Drag & Drop PDF/Word di sini</strong><span>atau klik untuk memilih file</span><small>Maksimum 10 MB · PDF atau .docx</small></div>}<input ref={input} className="hidden" type="file" accept=".pdf,.docx,application/pdf" onChange={e=>choose(e.target.files?.[0])}/></section>;
}
