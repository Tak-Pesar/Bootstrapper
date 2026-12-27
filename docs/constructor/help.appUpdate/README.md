[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / appUpdate

# help.appUpdate

An update is available for the application

```tl
help.appUpdate#ccbbce30 flags:# can_not_skip:flags.0?true id:int version:string text:string entities:Vector<MessageEntity> document:flags.1?Document url:flags.2?string sticker:flags.3?Document = help.AppUpdate;
```

* ID : `#ccbbce30`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.appUpdate/](https://tl.liveproto.dev/constructor/help.appUpdate/)
* Telegram docs : [core.telegram.org/constructor/help.appUpdate](https://core.telegram.org/constructor/help.appUpdate)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `can_not_skip` | `true` | Flag `flags.0` | Unskippable, the new info must be shown to the user (with a popup or something else) |
| `id` | `int` | Required | Update ID |
| `version` | `string` | Required | New version name |
| `text` | `string` | Required | Text description of the update |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Required | Message entities for styled text |
| `document` | [`Document`](../../type/Document/README.md) | Optional `flags.1` | Application binary |
| `url` | `string` | Optional `flags.2` | Application download URL |
| `sticker` | [`Document`](../../type/Document/README.md) | Optional `flags.3` | Associated sticker |

## Type

[`help.AppUpdate`](../../type/help.AppUpdate/README.md)

Other constructors of this type : [`help.noAppUpdate`](../../constructor/help.noAppUpdate/README.md)

## Related

[`help.noAppUpdate`](../../constructor/help.noAppUpdate/README.md) , [`help.appConfig`](../../constructor/help.appConfig/README.md) , [`help.appConfigNotModified`](../../constructor/help.appConfigNotModified/README.md)

## Layer history

* [Layer 129](../../layer/129/README.md) : Changed
* [Layer 104](../../layer/104/README.md) : Changed
* [Layer 102](../../layer/102/README.md) : Changed
* [Layer 101](../../layer/101/README.md) : Changed
* [Layer 83](../../layer/83/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
