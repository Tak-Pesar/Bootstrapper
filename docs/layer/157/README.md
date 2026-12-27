[Overview](../../README.md) / [Layers](../../layers.md) / Layer 157

# Layer 157

Compared with layer 156

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/157.json)
* Files : `157.json`
* Previous : [Layer 156](../../layer/156/README.md)
* Next : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/157/](https://tl.liveproto.dev/layer/157/)

Layer 157 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Constructors `~1`

### Changed 1

```diff
- messageActionGiftPremium#aba0f5c6 currency:string amount:long months:int = MessageAction;
+ messageActionGiftPremium#c83d6aec flags:# currency:string amount:long months:int crypto_currency:flags.0?string crypto_amount:flags.0?long = MessageAction;
```

[`messageActionGiftPremium`](../../constructor/messageActionGiftPremium/README.md)
