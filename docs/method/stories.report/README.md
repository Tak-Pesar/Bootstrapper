[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / report

# stories.report

Report a story

```tl
stories.report#19d8eb45 peer:InputPeer id:Vector<int> option:bytes message:string = ReportResult;
```

* ID : `#19d8eb45`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.report/](https://tl.liveproto.dev/method/stories.report/)
* Telegram docs : [core.telegram.org/method/stories.report](https://core.telegram.org/method/stories.report)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer that uploaded the story |
| `id` | `Vector<int>` | Required | IDs of the stories to report |
| `option` | `bytes` | Required | Menu option, intially empty |
| `message` | `string` | Required | Comment for report moderation |

## Result

[`ReportResult`](../../type/ReportResult/README.md)

Constructors that can be returned : [`reportResultChooseOption`](../../constructor/reportResultChooseOption/README.md) , [`reportResultAddComment`](../../constructor/reportResultAddComment/README.md) , [`reportResultReported`](../../constructor/reportResultReported/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Layer history

* [Layer 189](../../layer/189/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
