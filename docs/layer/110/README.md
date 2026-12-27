[Overview](../../README.md) / [Layers](../../layers.md) / Layer 110

# Layer 110

Compared with layer 109

* Date : 2020-02-13
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/30eaa49ffdbe03c1d0a788cbb7ecdd991d04b50f/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 109](../../layer/109/README.md)
* Next : [Layer 111](../../layer/111/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/110/](https://tl.liveproto.dev/layer/110/)

The previous layer was archived from another official client , so a few of these differences belong to the client and not to the layer : telegramdesktop/tdesktop , tdlib/td

## Methods `+2 ~1`

### Added 2

```diff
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

## Constructors `+4 -1`

### Added 4

```diff
+ bankCardOpenUrl#f568028a url:string name:string = BankCardOpenUrl;
+ messageEntityBankCard#761e6af4 offset:int length:int = MessageEntity;
+ payments.bankCardData#3e24e573 title:string open_urls:Vector<BankCardOpenUrl> = payments.BankCardData;
+ peerSelfLocated#f8ec284b expires:int = PeerLocated;
```

[`bankCardOpenUrl`](../../constructor/bankCardOpenUrl/README.md) , [`messageEntityBankCard`](../../constructor/messageEntityBankCard/README.md) , [`payments.bankCardData`](../../constructor/payments.bankCardData/README.md) , [`peerSelfLocated`](../../constructor/peerSelfLocated/README.md)

### Removed 1

```diff
- null#56730bcc = Null;
```

[`null`](../../constructor/null/README.md)

## Types `+2 -1`

### Added 2

[`BankCardOpenUrl`](../../type/BankCardOpenUrl/README.md) , [`payments.BankCardData`](../../type/payments.BankCardData/README.md)

### Removed 1

[`Null`](../../type/Null/README.md)
