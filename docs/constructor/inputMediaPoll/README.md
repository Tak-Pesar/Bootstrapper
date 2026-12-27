[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaPoll

# inputMediaPoll

A poll

```tl
inputMediaPoll#883a4108 flags:# poll:Poll correct_answers:flags.0?Vector<int> attached_media:flags.3?InputMedia solution:flags.1?string solution_entities:flags.1?Vector<MessageEntity> solution_media:flags.2?InputMedia = InputMedia;
```

* ID : `#883a4108`
* Schema : API , Layer 233
* Added : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaPoll/](https://tl.liveproto.dev/constructor/inputMediaPoll/)
* Telegram docs : [core.telegram.org/constructor/inputMediaPoll](https://core.telegram.org/constructor/inputMediaPoll)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `poll` | [`Poll`](../../type/Poll/README.md) | Required | The poll to send |
| `correct_answers` | `Vector<int>` | Optional `flags.0` | 0-based indices of the correct answers in the answers vector (for quiz polls) |
| `attached_media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.3` | Optional media attachment to display alongside the poll |
| `solution` | `string` | Optional `flags.1` | Text that is shown when a user chooses an incorrect answer or taps on the lamp icon in a quiz-style poll, 0-200 characters with at most 2 line feeds |
| `solution_entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Styled text message entities for the solution explanation |
| `solution_media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.2` | Optional media attachment shown alongside the quiz solution explanation |

## Type

[`InputMedia`](../../type/InputMedia/README.md)

Other constructors of this type : [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`inputMediaPaidMedia`](../../constructor/inputMediaPaidMedia/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) , [`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) , [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md)

## Related

[`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 112](../../layer/112/README.md) : Changed
* [Layer 109](../../layer/109/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Added
