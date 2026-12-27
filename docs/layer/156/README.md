[Overview](../../README.md) / [Layers](../../layers.md) / Layer 156

# Layer 156

Compared with layer 155

* Date : 2023-03-18
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/200b334f49ce8452707f92818de2c30a2b30a975/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 155](../../layer/155/README.md)
* Next : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/156/](https://tl.liveproto.dev/layer/156/)

## Methods `+2 -3`

### Added 2

```diff
+ auth.resetLoginEmail#7e960193 phone_number:string phone_code_hash:string = auth.SentCode;
+ http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
```

[`auth.resetLoginEmail`](../../method/auth.resetLoginEmail/README.md)

### Removed 3

```diff
- destroy_session#e7512126 session_id:long = DestroySessionRes;
- ping#7abe77ec ping_id:long = Pong;
- req_pq#60469778 nonce:int128 = ResPQ;
```

[`destroy_session`](../../method/destroy_session/README.md) , [`ping`](../../method/ping/README.md) , [`req_pq`](../../method/req_pq/README.md)

## Constructors `+3 ~1 -7`

### Added 3

```diff
+ gzip_packed#3072cfa1 packed_data:string = GzipPacked;
+ inputPeerPhotoFileLocationLegacy#27d69997 flags:# big:flags.0?true peer:InputPeer volume_id:long local_id:int = InputFileLocation;
+ inputStickerSetThumbLegacy#dbaeae9 stickerset:InputStickerSet volume_id:long local_id:int = InputFileLocation;
```

### Changed 1

```diff
- auth.sentCodeTypeEmailCode#5a159841 flags:# apple_signin_allowed:flags.0?true google_signin_allowed:flags.1?true email_pattern:string length:int next_phone_login_date:flags.2?int = auth.SentCodeType;
+ auth.sentCodeTypeEmailCode#f450f59b flags:# apple_signin_allowed:flags.0?true google_signin_allowed:flags.1?true email_pattern:string length:int reset_available_period:flags.3?int reset_pending_date:flags.4?int = auth.SentCodeType;
```

[`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md)

### Removed 7

```diff
- destroy_session_none#62d350c9 session_id:long = DestroySessionRes;
- destroy_session_ok#e22045fc session_id:long = DestroySessionRes;
- http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
- null#56730bcc = Null;
- p_q_inner_data#83c95aec pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 = P_Q_inner_data;
- p_q_inner_data_temp#3c6a84d4 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 expires_in:int = P_Q_inner_data;
- server_DH_params_fail#79cb045d nonce:int128 server_nonce:int128 new_nonce_hash:int128 = Server_DH_Params;
```

[`destroy_session_none`](../../constructor/destroy_session_none/README.md) , [`destroy_session_ok`](../../constructor/destroy_session_ok/README.md) , [`http_wait`](../../constructor/http_wait/README.md) , [`null`](../../constructor/null/README.md) , [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md) , [`server_DH_params_fail`](../../constructor/server_DH_params_fail/README.md)

## Types `+1 -3`

### Added 1

`GzipPacked`

### Removed 3

[`DestroySessionRes`](../../type/DestroySessionRes/README.md) , [`HttpWait`](../../type/HttpWait/README.md) , [`Null`](../../type/Null/README.md)
