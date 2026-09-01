<div 
    x-data="{ showPass: false }"
    style="
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        padding: 38px 32px;
        width: 370px;
        max-width: 100%;
        box-sizing: border-box;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    "
>
    <!-- Title -->
    <h1 style="
        font-size: 26px;
        font-weight: 800;
        color: #18181b;
        margin: 0 0 24px 0;
        text-align: center;
        letter-spacing: -0.02em;
    ">
        Sign In
    </h1>

    <!-- Login Form -->
    <form wire:submit="authenticate" style="margin: 0; padding: 0;">
        <!-- Username / Email Field -->
        <div style="margin-bottom: 18px; text-align: left;">
            <label style="
                display: block;
                font-size: 13px;
                font-weight: 700;
                color: #27272a;
                margin-bottom: 6px;
            ">
                Username / Email
            </label>
            <div style="position: relative;">
                <input 
                    type="email" 
                    wire:model="data.email" 
                    required 
                    autofocus
                    placeholder="Masukkan email atau username"
                    style="
                        width: 100%;
                        background: #f4f4f5;
                        border: 1.5px solid transparent;
                        border-radius: 10px;
                        padding: 12px 14px;
                        font-size: 13.5px;
                        font-weight: 500;
                        color: #18181b;
                        outline: none;
                        box-sizing: border-box;
                        transition: all 0.2s ease;
                    "
                    onfocus="this.style.background='#ffffff'; this.style.borderColor='#7c3aed'; this.style.boxShadow='0 0 0 3px rgba(124, 58, 237, 0.15)';"
                    onblur="this.style.background='#f4f4f5'; this.style.borderColor='transparent'; this.style.boxShadow='none';"
                >
            </div>
            @error('data.email')
                <span style="color: #ef4444; font-size: 11.5px; font-weight: 600; margin-top: 4px; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password Field with Toggle Eye Icon -->
        <div style="margin-bottom: 8px; text-align: left;">
            <label style="
                display: block;
                font-size: 13px;
                font-weight: 700;
                color: #27272a;
                margin-bottom: 6px;
            ">
                Password
            </label>
            <div style="position: relative; display: flex; align-items: center;">
                <input 
                    :type="showPass ? 'text' : 'password'"
                    wire:model="data.password" 
                    required 
                    placeholder="Masukkan kata sandi"
                    style="
                        width: 100%;
                        background: #f4f4f5;
                        border: 1.5px solid transparent;
                        border-radius: 10px;
                        padding: 12px 42px 12px 14px;
                        font-size: 13.5px;
                        font-weight: 500;
                        color: #18181b;
                        outline: none;
                        box-sizing: border-box;
                        transition: all 0.2s ease;
                    "
                    onfocus="this.style.background='#ffffff'; this.style.borderColor='#7c3aed'; this.style.boxShadow='0 0 0 3px rgba(124, 58, 237, 0.15)';"
                    onblur="this.style.background='#f4f4f5'; this.style.borderColor='transparent'; this.style.boxShadow='none';"
                >
                <!-- Toggle Eye Button -->
                <button 
                    type="button" 
                    @click="showPass = !showPass"
                    style="
                        position: absolute;
                        right: 12px;
                        background: none;
                        border: none;
                        cursor: pointer;
                        color: #71717a;
                        padding: 4px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 16px;
                        transition: color 0.2s;
                    "
                    onmouseover="this.style.color='#7c3aed';"
                    onmouseout="this.style.color='#71717a';"
                    title="Lihat / Sembunyikan Kata Sandi"
                >
                    <span x-show="!showPass">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </span>
                    <span x-show="showPass" x-cloak>
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                        </svg>
                    </span>
                </button>
            </div>
            @error('data.password')
                <span style="color: #ef4444; font-size: 11.5px; font-weight: 600; margin-top: 4px; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <!-- Lupa Password Link di Bawah Form Input Password -->
        <div style="text-align: right; margin-bottom: 22px;">
            <a 
                href="/" 
                style="
                    font-size: 12px;
                    font-weight: 600;
                    color: #7c3aed;
                    text-decoration: none;
                    transition: all 0.2s;
                "
                onmouseover="this.style.textDecoration='underline';"
                onmouseout="this.style.textDecoration='none';"
            >
                Lupa password?
            </a>
        </div>

        <!-- Sign In Button -->
        <button 
            type="submit" 
            style="
                width: 100%;
                background: #18181b;
                color: #ffffff;
                border: none;
                border-radius: 10px;
                padding: 13px;
                font-size: 14.5px;
                font-weight: 700;
                cursor: pointer;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                transition: all 0.2s ease;
            "
            onmouseover="this.style.background='#000000'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(0,0,0,0.25)';"
            onmouseout="this.style.background='#18181b'; this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.15)';"
        >
            Sign In
        </button>
    </form>

    <!-- Tombol Kembali ke Halaman Utama -->
    <div style="margin-top: 22px; text-align: center; border-top: 1px solid #f4f4f5; padding-top: 16px;">
        <a 
            href="/" 
            style="
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 12.5px;
                font-weight: 600;
                color: #71717a;
                text-decoration: none;
                transition: all 0.2s;
            "
            onmouseover="this.style.color='#7c3aed';"
            onmouseout="this.style.color='#71717a';"
        >
            <span>← Kembali ke Halaman Utama</span>
        </a>
    </div>
</div>
