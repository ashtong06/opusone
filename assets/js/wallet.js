<script>
const TOKEN_MINT_ADDRESS = "YOUR_SPL_TOKEN_MINT_ADDRESS";
const MINIMUM_REQUIRED = 1;

let userWallet = null;
let verifiedAccess = false;

const connectBtn = document.getElementById("connectWalletBtn");
const generateBtn = document.getElementById("generateBtn");

generateBtn.disabled = true;
generateBtn.style.opacity = "0.5";

async function connectWallet() {

    if (!window.solana || !window.solana.isPhantom) {
        window.open("https://phantom.app/", "_blank");
        return;
    }

    const resp = await window.solana.connect();
    userWallet = resp.publicKey.toString();

    connectBtn.innerText =
        userWallet.slice(0,4) + "..." + userWallet.slice(-4);

    await verifyWithBackend();
}

connectBtn.addEventListener("click", connectWallet);


async function verifyWithBackend() {

    const message = "Verify OPUSONE Access " + Date.now();
    const encodedMessage = new TextEncoder().encode(message);

    const signed = await window.solana.signMessage(encodedMessage, "utf8");

    const response = await fetch("verify-wallet.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            wallet: userWallet,
            message: message,
            signature: Array.from(signed.signature)
        })
    });

    const result = await response.json();

    if (result.access === true) {
        verifiedAccess = true;
        generateBtn.disabled = false;
        generateBtn.style.opacity = "1";
        connectBtn.style.border = "1px solid #00ff88";
    } else {
        alert("Token requirement not met.");
        verifiedAccess = false;
    }
}
</script>
