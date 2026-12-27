[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setShareTheme

# messages.setShareTheme

```tl
messages.setShareTheme#698a9b1a peer:InputPeer theme:ShareTheme = Bool;
```

* ID : `#698a9b1a`
* Schema : API , Layer 233
* Added : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setShareTheme/](https://tl.liveproto.dev/method/messages.setShareTheme/)
* Telegram docs : [core.telegram.org/method/messages.setShareTheme](https://core.telegram.org/method/messages.setShareTheme)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |
| `theme` | [`ShareTheme`](../../type/ShareTheme/README.md) | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.getShareThemeBackdrops`](../../method/messages.getShareThemeBackdrops/README.md) , [`messages.setChatTheme`](../../method/messages.setChatTheme/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
