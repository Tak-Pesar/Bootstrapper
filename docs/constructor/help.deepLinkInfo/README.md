[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / deepLinkInfo

# help.deepLinkInfo

Deep link info, see the here for more details

```tl
help.deepLinkInfo#6a4ee832 flags:# update_app:flags.0?true message:string entities:flags.1?Vector<MessageEntity> = help.DeepLinkInfo;
```

* ID : `#6a4ee832`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.deepLinkInfo/](https://tl.liveproto.dev/constructor/help.deepLinkInfo/)
* Telegram docs : [core.telegram.org/constructor/help.deepLinkInfo](https://core.telegram.org/constructor/help.deepLinkInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `update_app` | `true` | Flag `flags.0` | An update of the app is required to parse this link |
| `message` | `string` | Required | Message to show to the user |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Message entities for styled text |

## Type

[`help.DeepLinkInfo`](../../type/help.DeepLinkInfo/README.md)

Other constructors of this type : [`help.deepLinkInfoEmpty`](../../constructor/help.deepLinkInfoEmpty/README.md)

## Related

[`help.deepLinkInfoEmpty`](../../constructor/help.deepLinkInfoEmpty/README.md) , [`help.userInfo`](../../constructor/help.userInfo/README.md) , [`help.userInfoEmpty`](../../constructor/help.userInfoEmpty/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
