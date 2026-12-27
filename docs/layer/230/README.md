[Overview](../../README.md) / [Layers](../../layers.md) / Layer 230

# Layer 230

Compared with layer 229

* Date : 2026-10-08
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d36272b193057a114ef3a9fe7f15a8f8b587c489/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 229](../../layer/229/README.md)
* Next : [Layer 231](../../layer/231/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/230/](https://tl.liveproto.dev/layer/230/)

## Methods `+37 ~3`

### Added 37

```diff
+ auth.cancelWebTokenAuthorization#490dada1 web_auth_token:string = Bool;
+ bots.addUsername#3501c08a bot:InputUser username:string = Bool;
+ bots.removeUsername#c704147d bot:InputUser username:string = Bool;
+ payments.createOnrampSession#a2197cf6 flags:# provider:string crypto_currency:string address:string payment_method:flags.0?string base_currency:flags.1?string base_amount:flags.2?string memo:flags.3?string theme:flags.4?string success_return_url:flags.5?string fail_return_url:flags.6?string crypto_amount:flags.7?string = OnrampSession;
+ payments.getCurrencyRates#d35983e8 = payments.CurrencyRates;
+ payments.getOnrampAvailability#2ec29951 flags:# provider:string crypto_currency:string base_currency:flags.0?string = OnrampAvailability;
+ payments.getOnrampBaseCurrencies#1c8bedf3 provider:string crypto_currency:string = Vector<string>;
+ payments.getOnrampLimits#80e851fd flags:# provider:string crypto_currency:string base_currency:string payment_method:flags.0?string = OnrampLimits;
+ payments.getOnrampProviders#3f3e00dc flags:# crypto_currency:flags.0?string = Vector<OnrampProviderInfo>;
+ payments.getOnrampQuote#e06645fa flags:# provider:string crypto_currency:string base_currency:string base_amount:flags.0?string crypto_amount:flags.1?string payment_method:flags.2?string = OnrampQuote;
+ toncenter.getStreamingUrl#cdaf63c7 = toncenter.StreamingUrl;
+ toncenter.performApiRequest#8d7bdd61 flags:# post:flags.0?true endpoint:string query:flags.1?string payload:flags.2?string = toncenter.ApiResponse;
+ wallet.disableBackup#b0bf0da flags:# password:flags.0?InputCheckPasswordSRP new_public_key:flags.1?bytes proof:flags.2?WalletOwnershipProof = WalletState;
+ wallet.enableBackup#4500c525 flags:# parts:Vector<bytes> new_public_key:flags.1?bytes proof:flags.2?WalletOwnershipProof = WalletState;
+ wallet.exportSecretPhrase#9077c9ac flags:# password:flags.0?InputCheckPasswordSRP = wallet.SecretPhraseParts;
+ wallet.fetchEncryptedSecretPhrasePart#f53925cf token:string public_key:bytes = wallet.EncryptedSecretPhrasePart;
+ wallet.getBackupHolderDcs#d179d494 = Vector<wallet.HolderDc>;
+ wallet.getExistingWaltBalance#691f4360 = wallet.ExistingBalance;
+ wallet.getGaslessInfo#742df0a1 = Updates;
+ wallet.getNfts#8c12f3a4 offset:string limit:int = wallet.NftItems;
+ wallet.getProofChallenge#2025e697 = wallet.ProofChallenge;
+ wallet.getState#ab83b33a = WalletState;
+ wallet.getTransactions#a8830a83 flags:# inbound:flags.0?true outbound:flags.1?true offset:string limit:int = wallet.Transactions;
+ wallet.getTransactionsByIDs#811ceab6 id:Vector<string> = wallet.Transactions;
+ wallet.getTransactionsByMsgHash#a6bb795d msg_hash:Vector<string> = wallet.Transactions;
+ wallet.getUserAddresses#5275dfdd flags:# force:flags.0?true id:Vector<InputUser> addresses:Vector<string> = wallet.UserAddresses;
+ wallet.replaceWallet#d8c72eec flags:# wallet:InputWalletReplacement password:flags.0?InputCheckPasswordSRP = WalletState;
+ wallet.sendTransfer#d9e5d9e2 flags:# data_normal:bytes data_gasless:flags.0?bytes user_id:InputUser random_id:long = Updates;
+ wallet.tonConnectClaimRequest#66b57b41 flags:# declined:flags.1?true session_id:long msg_id:int app_request_id:string challenge_answer:flags.0?bytes = Bool;
+ wallet.tonConnectCloseSession#d63f61ce flags:# session_id:long body:flags.0?bytes = Bool;
+ wallet.tonConnectCreateSession#cc931046 dapp_client_id:string manifest_url:string = TonConnectSession;
+ wallet.tonConnectGetPending#11aee065 flags:# dapp_client_id:flags.0?string session_id:flags.1?long = wallet.TonConnectPending;
+ wallet.tonConnectGetSessions#a7ffb56e = wallet.TonConnectSessions;
+ wallet.tonConnectNextEventId#775d7244 session_id:long = TonConnectNextEventId;
+ wallet.tonConnectRegisterKey#338bcf1c session_id:long client_id:string = wallet.TonConnectChallenge;
+ wallet.tonConnectSubmitConnectResult#c2c00779 flags:# error:flags.0?true session_id:long challenge_answer:bytes body:bytes trace_id:flags.1?string = Bool;
+ wallet.tonConnectSubmitResponse#fac67d3c flags:# session_id:long msg_id:int body:bytes trace_id:flags.0?string = Bool;
```

[`auth.cancelWebTokenAuthorization`](../../method/auth.cancelWebTokenAuthorization/README.md) , [`bots.addUsername`](../../method/bots.addUsername/README.md) , [`bots.removeUsername`](../../method/bots.removeUsername/README.md) , [`payments.createOnrampSession`](../../method/payments.createOnrampSession/README.md) , [`payments.getCurrencyRates`](../../method/payments.getCurrencyRates/README.md) , [`payments.getOnrampAvailability`](../../method/payments.getOnrampAvailability/README.md) , [`payments.getOnrampBaseCurrencies`](../../method/payments.getOnrampBaseCurrencies/README.md) , [`payments.getOnrampLimits`](../../method/payments.getOnrampLimits/README.md) , [`payments.getOnrampProviders`](../../method/payments.getOnrampProviders/README.md) , [`payments.getOnrampQuote`](../../method/payments.getOnrampQuote/README.md) , [`toncenter.getStreamingUrl`](../../method/toncenter.getStreamingUrl/README.md) , [`toncenter.performApiRequest`](../../method/toncenter.performApiRequest/README.md) , [`wallet.disableBackup`](../../method/wallet.disableBackup/README.md) , [`wallet.enableBackup`](../../method/wallet.enableBackup/README.md) , [`wallet.exportSecretPhrase`](../../method/wallet.exportSecretPhrase/README.md) , [`wallet.fetchEncryptedSecretPhrasePart`](../../method/wallet.fetchEncryptedSecretPhrasePart/README.md) , [`wallet.getBackupHolderDcs`](../../method/wallet.getBackupHolderDcs/README.md) , [`wallet.getExistingWaltBalance`](../../method/wallet.getExistingWaltBalance/README.md) , [`wallet.getGaslessInfo`](../../method/wallet.getGaslessInfo/README.md) , [`wallet.getNfts`](../../method/wallet.getNfts/README.md) , [`wallet.getProofChallenge`](../../method/wallet.getProofChallenge/README.md) , [`wallet.getState`](../../method/wallet.getState/README.md) , [`wallet.getTransactions`](../../method/wallet.getTransactions/README.md) , [`wallet.getTransactionsByIDs`](../../method/wallet.getTransactionsByIDs/README.md) , [`wallet.getTransactionsByMsgHash`](../../method/wallet.getTransactionsByMsgHash/README.md) , [`wallet.getUserAddresses`](../../method/wallet.getUserAddresses/README.md) , [`wallet.replaceWallet`](../../method/wallet.replaceWallet/README.md) , [`wallet.sendTransfer`](../../method/wallet.sendTransfer/README.md) , [`wallet.tonConnectClaimRequest`](../../method/wallet.tonConnectClaimRequest/README.md) , [`wallet.tonConnectCloseSession`](../../method/wallet.tonConnectCloseSession/README.md) , [`wallet.tonConnectCreateSession`](../../method/wallet.tonConnectCreateSession/README.md) , [`wallet.tonConnectGetPending`](../../method/wallet.tonConnectGetPending/README.md) , [`wallet.tonConnectGetSessions`](../../method/wallet.tonConnectGetSessions/README.md) , [`wallet.tonConnectNextEventId`](../../method/wallet.tonConnectNextEventId/README.md) , [`wallet.tonConnectRegisterKey`](../../method/wallet.tonConnectRegisterKey/README.md) , [`wallet.tonConnectSubmitConnectResult`](../../method/wallet.tonConnectSubmitConnectResult/README.md) , [`wallet.tonConnectSubmitResponse`](../../method/wallet.tonConnectSubmitResponse/README.md)

### Changed 3

```diff
- auth.initFirebasePnvLogin#777df37a api_id:int api_hash:string = auth.FirebasePnvIntent;
+ auth.initFirebasePnvLogin#644f15c0 flags:# except_ids:flags.0?Vector<long> api_id:int api_hash:string = auth.FirebasePnvIntent;
- bots.checkUsername#87f2219b username:string = Bool;
+ bots.checkUsername#e3ac4c61 flags:# additional:flags.0?true username:string = Bool;
- bots.setCustomVerification#8b89dfbd flags:# enabled:flags.1?true bot:flags.0?InputUser peer:InputPeer custom_description:flags.2?string = Bool;
+ bots.setCustomVerification#f4946757 flags:# enabled:flags.1?true bot:flags.0?InputUser peer:InputPeer custom_description:flags.2?TextWithEntities = Bool;
```

[`auth.initFirebasePnvLogin`](../../method/auth.initFirebasePnvLogin/README.md) , [`bots.checkUsername`](../../method/bots.checkUsername/README.md) , [`bots.setCustomVerification`](../../method/bots.setCustomVerification/README.md)

## Constructors `+47 ~3 -1`

### Added 47

```diff
+ currencyRate#30d9743c currency:string rate:double = CurrencyRate;
+ inputWalletImported#66a66a3b flags:# public_key:bytes anchor_public_key:flags.0?bytes proof:WalletOwnershipProof = InputWalletReplacement;
+ inputWalletNew#63a440dc = InputWalletReplacement;
+ messageActionGramTransfer#9329ea33 flags:# comment_encrypted:flags.1?true amount:long peer_address:string transaction_id:string comment:flags.0?string = MessageAction;
+ messageActionWalletTonConnectRequest#69b8c4bf flags:# accepted:flags.2?true declined:flags.3?true session_id:long expires:int topic:flags.0?string trace_id:flags.1?string dapp_name:flags.4?string = MessageAction;
+ messageEntityTonAddress#fdabbfcd offset:int length:int = MessageEntity;
+ onrampAvailability#f9c84973 flags:# allowed:flags.0?true buy_allowed:flags.1?true country_code:string state:flags.2?string methods:Vector<OnrampMethodAvailability> = OnrampAvailability;
+ onrampLimits#7be2677e base_currency:string base_min_amount:string base_max_amount:string crypto_min_amount:string crypto_max_amount:string payment_method:string = OnrampLimits;
+ onrampMethodAvailability#9ec8c6a8 flags:# available:flags.0?true payment_method:string = OnrampMethodAvailability;
+ onrampProviderInfo#dc27582 flags:# supports_base_currencies:flags.0?true supports_limits:flags.1?true supports_quote:flags.2?true id:string name:string crypto_currencies:Vector<string> = OnrampProviderInfo;
+ onrampQuote#7a8011e9 base_currency:string base_amount:string crypto_currency:string crypto_amount:string crypto_price:string fee_amount:string extra_fee_amount:string network_fee_amount:string total_amount:string payment_method:string expires_date:int = OnrampQuote;
+ onrampSession#d1e42e24 provider:string session_id:string url:string expires_date:int = OnrampSession;
+ payments.currencyRates#bbcce4c2 rates:Vector<CurrencyRate> = payments.CurrencyRates;
+ textTonAddress#3cd2a36a text:RichText = RichText;
+ toncenter.apiResponse#ac8dfe19 response:DataJSON = toncenter.ApiResponse;
+ toncenter.streamingUrl#19887601 url:string expires:int = toncenter.StreamingUrl;
+ tonConnectManifest#12229264 flags:# url:string name:string icon:flags.0?WebDocument = TonConnectManifest;
+ tonConnectNextEventId#582464e3 event_id:long = TonConnectNextEventId;
+ tonConnectRequest#a15f8513 flags:# session_id:long msg_id:int body:bytes expires:int topic:flags.0?string trace_id:flags.1?string = TonConnectRequest;
+ tonConnectSession#126556c6 flags:# pending:flags.0?true closing:flags.1?true closed:flags.2?true id:long dapp_client_id:string client_id:flags.3?string nonce:bytes manifest:flags.4?TonConnectManifest manifest_error:flags.5?int date:int = TonConnectSession;
+ updateSentWalletTransaction#b1434d4a flags:# gasless:flags.0?true msg_hash:string transaction:flags.1?WalletTransaction = Update;
+ updateWalletGaslessInfo#a8ae1cac flags:# available:flags.0?true left:int reset_at:int min_amount:long relayer_address:string = Update;
+ updateWalletState#6ac3f2aa state:WalletState = Update;
+ updateWalletTonConnectPendingDisconnect#d1ee8199 session_ids:Vector<long> = Update;
+ updateWalletTonConnectSession#50a38e0e session:TonConnectSession = Update;
+ wallet.encryptedSecretPhrasePart#18e82537 data:bytes = wallet.EncryptedSecretPhrasePart;
+ wallet.existingBalance#bde90a8d flags:# has_balance:flags.0?true url:string = wallet.ExistingBalance;
+ wallet.holderDc#f9d612ef dc:int public_key:bytes = wallet.HolderDc;
+ wallet.nftAttribute#4c1ef10e trait_type:string value:string = wallet.NftAttribute;
+ wallet.nftItem#3441fd1c flags:# collection_address:flags.0?string address:string owner_address:string index:string name:flags.1?string description:flags.2?string image:flags.3?WebDocument image_small:flags.4?WebDocument content_url:flags.5?WebDocument lottie:flags.6?WebDocument attributes:flags.7?Vector<wallet.NftAttribute> extra:flags.8?DataJSON = wallet.NftItem;
+ wallet.nftItems#794d486f flags:# items:Vector<wallet.NftItem> next_offset:flags.0?string = wallet.NftItems;
+ wallet.proofChallenge#99e41707 payload:string expires:int domain:string = wallet.ProofChallenge;
+ wallet.secretPhraseParts#e6d0ef01 token:string dcs:Vector<int> = wallet.SecretPhraseParts;
+ wallet.tonConnectChallenge#4bc89693 challenge:bytes event_id:long = wallet.TonConnectChallenge;
+ wallet.tonConnectPending#85c0f124 session:TonConnectSession requests:Vector<TonConnectRequest> = wallet.TonConnectPending;
+ wallet.tonConnectSessions#e1f6896 sessions:Vector<TonConnectSession> = wallet.TonConnectSessions;
+ wallet.transactions#4322d5a5 flags:# balance:long transactions:Vector<WalletTransaction> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = wallet.Transactions;
+ wallet.userAddresses#928e7b55 addresses:Vector<WalletUserAddress> users:Vector<User> = wallet.UserAddresses;
+ walletOwnershipProof#60bccb0d timestamp:int signature:bytes = WalletOwnershipProof;
+ walletState#95c5346b flags:# backup_enabled:flags.0?true can_export_phrase:flags.1?true can_enable_backup:flags.2?true address:string public_key:bytes balance:long = WalletState;
+ walletStateEmpty#9cb9b2ec flags:# creating:flags.0?true = WalletState;
+ walletTransaction#952dc143 flags:# incoming:flags.0?true gasless:flags.1?true failed:flags.2?true key_change:flags.5?true comment_encrypted:flags.6?true id:string amount:long fee:long date:int peer:WalletTransactionPeer comment:flags.3?string tx_hash:flags.4?string nft:flags.7?wallet.NftItem = WalletTransaction;
+ walletTransactionPeerAddress#62cc1bc flags:# address:string domain:flags.0?string = WalletTransactionPeer;
+ walletTransactionPeerOnramp#e595186e flags:# address:string domain:flags.0?string provider_name:string = WalletTransactionPeer;
+ walletTransactionPeerUnsupported#728bed5a = WalletTransactionPeer;
+ walletTransactionPeerUser#d4ea706d flags:# user_id:long address:string domain:flags.0?string = WalletTransactionPeer;
+ walletUserAddress#fe78eecc flags:# user_id:flags.0?long address:string public_key:bytes = WalletUserAddress;
```

[`currencyRate`](../../constructor/currencyRate/README.md) , [`inputWalletImported`](../../constructor/inputWalletImported/README.md) , [`inputWalletNew`](../../constructor/inputWalletNew/README.md) , [`messageActionGramTransfer`](../../constructor/messageActionGramTransfer/README.md) , [`messageActionWalletTonConnectRequest`](../../constructor/messageActionWalletTonConnectRequest/README.md) , [`messageEntityTonAddress`](../../constructor/messageEntityTonAddress/README.md) , [`onrampAvailability`](../../constructor/onrampAvailability/README.md) , [`onrampLimits`](../../constructor/onrampLimits/README.md) , [`onrampMethodAvailability`](../../constructor/onrampMethodAvailability/README.md) , [`onrampProviderInfo`](../../constructor/onrampProviderInfo/README.md) , [`onrampQuote`](../../constructor/onrampQuote/README.md) , [`onrampSession`](../../constructor/onrampSession/README.md) , [`payments.currencyRates`](../../constructor/payments.currencyRates/README.md) , [`textTonAddress`](../../constructor/textTonAddress/README.md) , [`toncenter.apiResponse`](../../constructor/toncenter.apiResponse/README.md) , [`toncenter.streamingUrl`](../../constructor/toncenter.streamingUrl/README.md) , [`tonConnectManifest`](../../constructor/tonConnectManifest/README.md) , [`tonConnectNextEventId`](../../constructor/tonConnectNextEventId/README.md) , [`tonConnectRequest`](../../constructor/tonConnectRequest/README.md) , [`tonConnectSession`](../../constructor/tonConnectSession/README.md) , [`updateSentWalletTransaction`](../../constructor/updateSentWalletTransaction/README.md) , [`updateWalletGaslessInfo`](../../constructor/updateWalletGaslessInfo/README.md) , [`updateWalletState`](../../constructor/updateWalletState/README.md) , [`updateWalletTonConnectPendingDisconnect`](../../constructor/updateWalletTonConnectPendingDisconnect/README.md) , [`updateWalletTonConnectSession`](../../constructor/updateWalletTonConnectSession/README.md) , [`wallet.encryptedSecretPhrasePart`](../../constructor/wallet.encryptedSecretPhrasePart/README.md) , [`wallet.existingBalance`](../../constructor/wallet.existingBalance/README.md) , [`wallet.holderDc`](../../constructor/wallet.holderDc/README.md) , [`wallet.nftAttribute`](../../constructor/wallet.nftAttribute/README.md) , [`wallet.nftItem`](../../constructor/wallet.nftItem/README.md) , [`wallet.nftItems`](../../constructor/wallet.nftItems/README.md) , [`wallet.proofChallenge`](../../constructor/wallet.proofChallenge/README.md) , [`wallet.secretPhraseParts`](../../constructor/wallet.secretPhraseParts/README.md) , [`wallet.tonConnectChallenge`](../../constructor/wallet.tonConnectChallenge/README.md) , [`wallet.tonConnectPending`](../../constructor/wallet.tonConnectPending/README.md) , [`wallet.tonConnectSessions`](../../constructor/wallet.tonConnectSessions/README.md) , [`wallet.transactions`](../../constructor/wallet.transactions/README.md) , [`wallet.userAddresses`](../../constructor/wallet.userAddresses/README.md) , [`walletOwnershipProof`](../../constructor/walletOwnershipProof/README.md) , [`walletState`](../../constructor/walletState/README.md) , [`walletStateEmpty`](../../constructor/walletStateEmpty/README.md) , [`walletTransaction`](../../constructor/walletTransaction/README.md) , [`walletTransactionPeerAddress`](../../constructor/walletTransactionPeerAddress/README.md) , [`walletTransactionPeerOnramp`](../../constructor/walletTransactionPeerOnramp/README.md) , [`walletTransactionPeerUnsupported`](../../constructor/walletTransactionPeerUnsupported/README.md) , [`walletTransactionPeerUser`](../../constructor/walletTransactionPeerUser/README.md) , [`walletUserAddress`](../../constructor/walletUserAddress/README.md)

### Changed 3

```diff
- botVerification#f93cd45c bot_id:long icon:long description:string = BotVerification;
+ botVerification#f72e0ed9 bot_id:long icon:long description:TextWithEntities = BotVerification;
- botVerifierSettings#b0cd6617 flags:# can_modify_custom_description:flags.1?true icon:long company:string custom_description:flags.0?string = BotVerifierSettings;
+ botVerifierSettings#a12aefff flags:# can_modify_custom_description:flags.1?true icon:long company:string custom_description:flags.0?TextWithEntities = BotVerifierSettings;
- username#b4073647 flags:# editable:flags.0?true active:flags.1?true username:string = Username;
+ username#b4073647 flags:# editable:flags.0?true active:flags.1?true deletable:flags.2?true expired:flags.3?true username:string = Username;
```

[`botVerification`](../../constructor/botVerification/README.md) , [`botVerifierSettings`](../../constructor/botVerifierSettings/README.md) , [`username`](../../constructor/username/README.md)

### Removed 1

```diff
- inputPasskeyCredentialFirebasePNV#5b1ccb28 pnv_token:string = InputPasskeyCredential;
```

## Types `+33`

### Added 33

[`CurrencyRate`](../../type/CurrencyRate/README.md) , [`InputWalletReplacement`](../../type/InputWalletReplacement/README.md) , [`OnrampAvailability`](../../type/OnrampAvailability/README.md) , [`OnrampLimits`](../../type/OnrampLimits/README.md) , [`OnrampMethodAvailability`](../../type/OnrampMethodAvailability/README.md) , [`OnrampProviderInfo`](../../type/OnrampProviderInfo/README.md) , [`OnrampQuote`](../../type/OnrampQuote/README.md) , [`OnrampSession`](../../type/OnrampSession/README.md) , [`payments.CurrencyRates`](../../type/payments.CurrencyRates/README.md) , [`toncenter.ApiResponse`](../../type/toncenter.ApiResponse/README.md) , [`toncenter.StreamingUrl`](../../type/toncenter.StreamingUrl/README.md) , [`TonConnectManifest`](../../type/TonConnectManifest/README.md) , [`TonConnectNextEventId`](../../type/TonConnectNextEventId/README.md) , [`TonConnectRequest`](../../type/TonConnectRequest/README.md) , [`TonConnectSession`](../../type/TonConnectSession/README.md) , [`wallet.EncryptedSecretPhrasePart`](../../type/wallet.EncryptedSecretPhrasePart/README.md) , [`wallet.ExistingBalance`](../../type/wallet.ExistingBalance/README.md) , [`wallet.HolderDc`](../../type/wallet.HolderDc/README.md) , [`wallet.NftAttribute`](../../type/wallet.NftAttribute/README.md) , [`wallet.NftItem`](../../type/wallet.NftItem/README.md) , [`wallet.NftItems`](../../type/wallet.NftItems/README.md) , [`wallet.ProofChallenge`](../../type/wallet.ProofChallenge/README.md) , [`wallet.SecretPhraseParts`](../../type/wallet.SecretPhraseParts/README.md) , [`wallet.TonConnectChallenge`](../../type/wallet.TonConnectChallenge/README.md) , [`wallet.TonConnectPending`](../../type/wallet.TonConnectPending/README.md) , [`wallet.TonConnectSessions`](../../type/wallet.TonConnectSessions/README.md) , [`wallet.Transactions`](../../type/wallet.Transactions/README.md) , [`wallet.UserAddresses`](../../type/wallet.UserAddresses/README.md) , [`WalletOwnershipProof`](../../type/WalletOwnershipProof/README.md) , [`WalletState`](../../type/WalletState/README.md) , [`WalletTransaction`](../../type/WalletTransaction/README.md) , [`WalletTransactionPeer`](../../type/WalletTransactionPeer/README.md) , [`WalletUserAddress`](../../type/WalletUserAddress/README.md)
