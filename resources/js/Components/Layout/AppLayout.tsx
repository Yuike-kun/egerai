import { Link } from '@inertiajs/react';
import { Bot, FileText, History, Home, LogIn, Menu, PenLine } from 'lucide-react';
import { PropsWithChildren, useState } from 'react';

export default function AppLayout({ children }: PropsWithChildren) {
 const [open, setOpen] = useState(false);
 return <><header className="site-header"><Link href="/" className="brand"><img src="/images/logo-egerai-icon.png"/><span><b>e-GeRAI</b><small>GENERATE & ASISTENSI KKPRL</small></span></Link><button className="menu" onClick={()=>setOpen(!open)}><Menu/></button><nav className={open ? 'nav open' : 'nav'}><Link href="/"><Home/> Beranda</Link><Link href="/proposal-manual"><PenLine/> Formulir Manual</Link><Link href="/history"><History/> Riwayat</Link><Link href="/asisten"><Bot/> Bantuan</Link><Link className="login" href="/login-pegawai"><LogIn/> Login Pegawai</Link></nav><div className="ministry"><img src="/images/logo-kkp.png"/><span>Kementerian Kelautan<br/><b>dan Perikanan</b></span></div></header>{children}<footer>© 2026 Balai Penataan Ruang Laut Makassar · Direktorat Jenderal Penataan Ruang Laut</footer></>;
}
