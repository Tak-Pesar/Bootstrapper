[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / rateTranscribedAudio

# messages.rateTranscribedAudio

Rate transcribed voice message

```tl
messages.rateTranscribedAudio#7f1d072f peer:InputPeer msg_id:int transcription_id:long good:Bool = Bool;
```

* ID : `#7f1d072f`
* Schema : API , Layer 233
* Added : [Layer 143](../../layer/143/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.rateTranscribedAudio/](https://tl.liveproto.dev/method/messages.rateTranscribedAudio/)
* Telegram docs : [core.telegram.org/method/messages.rateTranscribedAudio](https://core.telegram.org/method/messages.rateTranscribedAudio)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the voice message was sent |
| `msg_id` | `int` | Required | Message ID |
| `transcription_id` | `long` | Required | Transcription ID |
| `good` | [`Bool`](../../type/Bool/README.md) | Required | Whether the transcription was correct |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.transcribeAudio`](../../method/messages.transcribeAudio/README.md) , [`messages.transcribeAudioFile`](../../method/messages.transcribeAudioFile/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Added
