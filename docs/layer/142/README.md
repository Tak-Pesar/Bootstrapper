[Overview](../../README.md) / [Layers](../../layers.md) / Layer 142

# Layer 142

Compared with layer 141

* Date : 2022-05-19
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4665ea28544cdf8dfa5ac91f184997291ba038a8/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 141](../../layer/141/README.md)
* Next : [Layer 143](../../layer/143/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/142/](https://tl.liveproto.dev/layer/142/)

Layer 141 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Constructors `~1`

### Changed 1

```diff
- phoneConnection#9d4c17c0 id:long ip:string ipv6:string port:int peer_tag:bytes = PhoneConnection;
+ phoneConnection#9cc123c7 flags:# tcp:flags.0?true id:long ip:string ipv6:string port:int peer_tag:bytes = PhoneConnection;
```

[`phoneConnection`](../../constructor/phoneConnection/README.md)
