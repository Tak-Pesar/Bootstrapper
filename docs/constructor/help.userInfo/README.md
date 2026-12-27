[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / userInfo

# help.userInfo

Internal use

```tl
help.userInfo#1eb3758 message:string entities:Vector<MessageEntity> author:string date:int = help.UserInfo;
```

* ID : `#01eb3758`
* Schema : API , Layer 233
* Added : [Layer 89](../../layer/89/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.userInfo/](https://tl.liveproto.dev/constructor/help.userInfo/)
* Telegram docs : [core.telegram.org/constructor/help.userInfo](https://core.telegram.org/constructor/help.userInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `message` | `string` | Required | Info |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Required | Message entities for styled text |
| `author` | `string` | Required | Author |
| `date` | `int` | Required | Date |

## Type

[`help.UserInfo`](../../type/help.UserInfo/README.md)

Other constructors of this type : [`help.userInfoEmpty`](../../constructor/help.userInfoEmpty/README.md)

## Related

[`help.userInfoEmpty`](../../constructor/help.userInfoEmpty/README.md) , [`help.deepLinkInfo`](../../constructor/help.deepLinkInfo/README.md) , [`help.deepLinkInfoEmpty`](../../constructor/help.deepLinkInfoEmpty/README.md)

## Layer history

* [Layer 89](../../layer/89/README.md) : Added
