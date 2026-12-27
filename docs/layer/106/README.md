[Overview](../../README.md) / [Layers](../../layers.md) / Layer 106

# Layer 106

Compared with layer 105

* Date : 2019-10-13
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/daa33a572695176283a29613f02f88739153351b/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 105](../../layer/105/README.md)
* Next : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/106/](https://tl.liveproto.dev/layer/106/)

## Methods `+2`

### Added 2

```diff
+ wallet.getKeySecretSalt#b57f346 revoke:Bool = wallet.KeySecretSalt;
+ wallet.sendLiteRequest#e2c9d33e body:bytes = wallet.LiteResponse;
```

## Constructors `+2`

### Added 2

```diff
+ wallet.liteResponse#764386d7 response:bytes = wallet.LiteResponse;
+ wallet.secretSalt#dd484d64 salt:bytes = wallet.KeySecretSalt;
```

## Types `+2`

### Added 2

`wallet.KeySecretSalt` , `wallet.LiteResponse`
