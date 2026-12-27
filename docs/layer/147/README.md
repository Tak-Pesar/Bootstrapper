[Overview](../../README.md) / [Layers](../../layers.md) / Layer 147

# Layer 147

Compared with layer 146

* Date : 2022-09-26
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/7ccaaf3b706b03fbafb7daec0d1cb5d595c0aa1b/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 146](../../layer/146/README.md)
* Next : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/147/](https://tl.liveproto.dev/layer/147/)

## Methods `+1 -3`

### Added 1

```diff
+ http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
```

### Removed 3

```diff
- destroy_session#e7512126 session_id:long = DestroySessionRes;
- ping#7abe77ec ping_id:long = Pong;
- req_pq#60469778 nonce:int128 = ResPQ;
```

[`destroy_session`](../../method/destroy_session/README.md) , [`ping`](../../method/ping/README.md) , [`req_pq`](../../method/req_pq/README.md)

## Constructors `+4 ~2 -7`

### Added 4

```diff
+ gzip_packed#3072cfa1 packed_data:string = GzipPacked;
+ inputPeerPhotoFileLocationLegacy#27d69997 flags:# big:flags.0?true peer:InputPeer volume_id:long local_id:int = InputFileLocation;
+ inputStickerSetThumbLegacy#dbaeae9 stickerset:InputStickerSet volume_id:long local_id:int = InputFileLocation;
+ stickerKeyword#fcfeb29c document_id:long keyword:Vector<string> = StickerKeyword;
```

[`stickerKeyword`](../../constructor/stickerKeyword/README.md)

### Changed 2

```diff
- messages.stickerSet#b60a24a6 set:StickerSet packs:Vector<StickerPack> documents:Vector<Document> = messages.StickerSet;
+ messages.stickerSet#6e153f16 set:StickerSet packs:Vector<StickerPack> keywords:Vector<StickerKeyword> documents:Vector<Document> = messages.StickerSet;
- stickerSetFullCovered#1aed5ee5 set:StickerSet packs:Vector<StickerPack> documents:Vector<Document> = StickerSetCovered;
+ stickerSetFullCovered#40d13c0e set:StickerSet packs:Vector<StickerPack> keywords:Vector<StickerKeyword> documents:Vector<Document> = StickerSetCovered;
```

[`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`stickerSetFullCovered`](../../constructor/stickerSetFullCovered/README.md)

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

## Types `+2 -3`

### Added 2

`GzipPacked`

[`StickerKeyword`](../../type/StickerKeyword/README.md)

### Removed 3

[`DestroySessionRes`](../../type/DestroySessionRes/README.md) , [`HttpWait`](../../type/HttpWait/README.md) , [`Null`](../../type/Null/README.md)
