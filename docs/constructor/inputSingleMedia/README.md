[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputSingleMedia

# inputSingleMedia

A single media in an album or grouped media sent with [messages.sendMultiMedia](../../method/messages.sendMultiMedia/README.md)

```tl
inputSingleMedia#1cc6e91f flags:# media:InputMedia random_id:long message:string entities:flags.0?Vector<MessageEntity> = InputSingleMedia;
```

* ID : `#1cc6e91f`
* Schema : API , Layer 233
* Added : [Layer 73](../../layer/73/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputSingleMedia/](https://tl.liveproto.dev/constructor/inputSingleMedia/)
* Telegram docs : [core.telegram.org/constructor/inputSingleMedia](https://core.telegram.org/constructor/inputSingleMedia)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Required | The media |
| `random_id` | `long` | Required | Unique client media ID required to prevent message resending. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `message` | `string` | Required | A caption for the media |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.0` | Message entities for styled text |

## Type

[`InputSingleMedia`](../../type/InputSingleMedia/README.md)

## Related

[`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 73](../../layer/73/README.md) : Added
