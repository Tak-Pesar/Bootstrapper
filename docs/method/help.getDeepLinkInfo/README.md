[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / getDeepLinkInfo

# help.getDeepLinkInfo

Get info about an unsupported deep link, see here for more info

```tl
help.getDeepLinkInfo#3fedc75f path:string = help.DeepLinkInfo;
```

* ID : `#3fedc75f`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.getDeepLinkInfo/](https://tl.liveproto.dev/method/help.getDeepLinkInfo/)
* Telegram docs : [core.telegram.org/method/help.getDeepLinkInfo](https://core.telegram.org/method/help.getDeepLinkInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `path` | `string` | Required | Path component of a tg: link |

## Result

[`help.DeepLinkInfo`](../../type/help.DeepLinkInfo/README.md)

Constructors that can be returned : [`help.deepLinkInfoEmpty`](../../constructor/help.deepLinkInfoEmpty/README.md) , [`help.deepLinkInfo`](../../constructor/help.deepLinkInfo/README.md)

## Related

[`help.getUserInfo`](../../method/help.getUserInfo/README.md) , [`help.editUserInfo`](../../method/help.editUserInfo/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
