[Overview](../../README.md) / [Layers](../../layers.md) / Layer 110

# Layer 110

Compared with layer 109

* Date : 2020-02-13
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/30eaa49ffdbe03c1d0a788cbb7ecdd991d04b50f/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 109](../../layer/109/README.md)
* Next : [Layer 111](../../layer/111/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/110/](https://tl.liveproto.dev/layer/110/)

## Methods `+3 ~1 -1`

### Added 3

```diff
+ http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
+ messages.toggleStickerSets#b5052fea flags:# uninstall:flags.0?true archive:flags.1?true unarchive:flags.2?true stickersets:Vector<InputStickerSet> = Bool;
+ payments.getBankCardData#2e79d779 number:string = payments.BankCardData;
```

[`messages.toggleStickerSets`](../../method/messages.toggleStickerSets/README.md) , [`payments.getBankCardData`](../../method/payments.getBankCardData/README.md)

### Changed 1

```diff
- contacts.getLocated#a356056 geo_point:InputGeoPoint = Updates;
+ contacts.getLocated#d348bc44 flags:# background:flags.1?true geo_point:InputGeoPoint self_expires:flags.0?int = Updates;
```

[`contacts.getLocated`](../../method/contacts.getLocated/README.md)

### Removed 1

```diff
- req_pq#60469778 nonce:int128 = ResPQ;
```

[`req_pq`](../../method/req_pq/README.md)

## Constructors `+5 -4`

### Added 5

```diff
+ bankCardOpenUrl#f568028a url:string name:string = BankCardOpenUrl;
+ gzip_packed#3072cfa1 packed_data:string = GzipPacked;
+ messageEntityBankCard#761e6af4 offset:int length:int = MessageEntity;
+ payments.bankCardData#3e24e573 title:string open_urls:Vector<BankCardOpenUrl> = payments.BankCardData;
+ peerSelfLocated#f8ec284b expires:int = PeerLocated;
```

[`bankCardOpenUrl`](../../constructor/bankCardOpenUrl/README.md) , [`messageEntityBankCard`](../../constructor/messageEntityBankCard/README.md) , [`payments.bankCardData`](../../constructor/payments.bankCardData/README.md) , [`peerSelfLocated`](../../constructor/peerSelfLocated/README.md)

### Removed 4

```diff
- http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
- null#56730bcc = Null;
- p_q_inner_data#83c95aec pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 = P_Q_inner_data;
- p_q_inner_data_temp#3c6a84d4 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 expires_in:int = P_Q_inner_data;
```

[`http_wait`](../../constructor/http_wait/README.md) , [`null`](../../constructor/null/README.md) , [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md)

## Types `+3 -2`

### Added 3

`GzipPacked`

[`BankCardOpenUrl`](../../type/BankCardOpenUrl/README.md) , [`payments.BankCardData`](../../type/payments.BankCardData/README.md)

### Removed 2

[`HttpWait`](../../type/HttpWait/README.md) , [`Null`](../../type/Null/README.md)
