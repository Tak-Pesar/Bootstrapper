[Overview](../../README.md) / [Layers](../../layers.md) / Layer 194

# Layer 194

Compared with layer 193

* Date : 2024-11-17
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/679c7f95258ff0729b1be652edff01673c512508/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 193](../../layer/193/README.md)
* Next : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/194/](https://tl.liveproto.dev/layer/194/)

## Methods `+4 ~1 -3`

### Added 4

```diff
+ http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
+ invokeWithApnsSecretPrefix#0dae54f8 nonce:string secret:string = Error;
+ invokeWithBusinessConnectionPrefix#dd289f8e connection_id:string = Error;
+ invokeWithGooglePlayIntegrityPrefix#1df92984 nonce:string token:string = Error;
```

### Changed 1

```diff
- payments.botCancelStarsSubscription#57f9ece6 flags:# restore:flags.0?true user_id:InputUser invoice_slug:flags.1?string charge_id:flags.2?string = Bool;
+ payments.botCancelStarsSubscription#6dfa0622 flags:# restore:flags.0?true user_id:InputUser charge_id:string = Bool;
```

[`payments.botCancelStarsSubscription`](../../method/payments.botCancelStarsSubscription/README.md)

### Removed 3

```diff
- destroy_session#e7512126 session_id:long = DestroySessionRes;
- ping#7abe77ec ping_id:long = Pong;
- req_pq#60469778 nonce:int128 = ResPQ;
```

[`destroy_session`](../../method/destroy_session/README.md) , [`ping`](../../method/ping/README.md) , [`req_pq`](../../method/req_pq/README.md)

## Constructors `+3 ~2 -8`

### Added 3

```diff
+ gzip_packed#3072cfa1 packed_data:string = GzipPacked;
+ inputPeerPhotoFileLocationLegacy#27d69997 flags:# big:flags.0?true peer:InputPeer volume_id:long local_id:int = InputFileLocation;
+ inputStickerSetThumbLegacy#dbaeae9 stickerset:InputStickerSet volume_id:long local_id:int = InputFileLocation;
```

### Changed 2

```diff
- messageActionPaymentSent#96163f56 flags:# recurring_init:flags.2?true recurring_used:flags.3?true currency:string total_amount:long invoice_slug:flags.0?string = MessageAction;
+ messageActionPaymentSent#c624b16e flags:# recurring_init:flags.2?true recurring_used:flags.3?true currency:string total_amount:long invoice_slug:flags.0?string subscription_until_date:flags.4?int = MessageAction;
- messageActionPaymentSentMe#8f31b327 flags:# recurring_init:flags.2?true recurring_used:flags.3?true currency:string total_amount:long payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string charge:PaymentCharge = MessageAction;
+ messageActionPaymentSentMe#ffa00ccc flags:# recurring_init:flags.2?true recurring_used:flags.3?true currency:string total_amount:long payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string charge:PaymentCharge subscription_until_date:flags.4?int = MessageAction;
```

[`messageActionPaymentSent`](../../constructor/messageActionPaymentSent/README.md) , [`messageActionPaymentSentMe`](../../constructor/messageActionPaymentSentMe/README.md)

### Removed 8

```diff
- destroy_session_none#62d350c9 session_id:long = DestroySessionRes;
- destroy_session_ok#e22045fc session_id:long = DestroySessionRes;
- http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
- null#56730bcc = Null;
- p_q_inner_data#83c95aec pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 = P_Q_inner_data;
- p_q_inner_data_temp#3c6a84d4 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 expires_in:int = P_Q_inner_data;
- server_DH_params_fail#79cb045d nonce:int128 server_nonce:int128 new_nonce_hash:int128 = Server_DH_Params;
- updateBotSubscriptionExpire#2d13c6ee user_id:long payload:string invoice_slug:string until_date:int qts:int = Update;
```

[`destroy_session_none`](../../constructor/destroy_session_none/README.md) , [`destroy_session_ok`](../../constructor/destroy_session_ok/README.md) , [`http_wait`](../../constructor/http_wait/README.md) , [`null`](../../constructor/null/README.md) , [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md) , [`server_DH_params_fail`](../../constructor/server_DH_params_fail/README.md)

## Types `+1 -3`

### Added 1

`GzipPacked`

### Removed 3

[`DestroySessionRes`](../../type/DestroySessionRes/README.md) , [`HttpWait`](../../type/HttpWait/README.md) , [`Null`](../../type/Null/README.md)
