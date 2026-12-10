import wasmUrl from '@arshad-shah/qpdf-wasm/qpdf.wasm?url';
import { configure, encrypt } from '@arshad-shah/qpdf-wasm';

configure({ wasmUrl });

self.addEventListener('message', async ({ data }) => {
    try {
        const ownerBytes = self.crypto.getRandomValues(new Uint8Array(32));
        const ownerPassword = Array.from(ownerBytes, (byte) => byte.toString(16).padStart(2, '0')).join('');
        const result = await encrypt(new Uint8Array(data.bytes), {
            userPassword: data.password,
            ownerPassword,
        });

        self.postMessage({ bytes: result.bytes }, [result.bytes.buffer]);
    } catch (error) {
        self.postMessage({ error: error instanceof Error ? error.message : 'PDF encryption failed.' });
    }
});