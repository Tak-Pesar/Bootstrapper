[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / transcribeAudioFile

# messages.transcribeAudioFile

```tl
messages.transcribeAudioFile#72d2ef7 file:InputFile = messages.TranscribedAudio;
```

* ID : `#072d2ef7`
* Schema : API , Layer 233
* Added : [Layer 233](../../layer/233/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.transcribeAudioFile/](https://tl.liveproto.dev/method/messages.transcribeAudioFile/)
* Telegram docs : [core.telegram.org/method/messages.transcribeAudioFile](https://core.telegram.org/method/messages.transcribeAudioFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Required |  |

## Result

[`messages.TranscribedAudio`](../../type/messages.TranscribedAudio/README.md)

Constructors that can be returned : [`messages.transcribedAudio`](../../constructor/messages.transcribedAudio/README.md)

## Related

[`messages.transcribeAudio`](../../method/messages.transcribeAudio/README.md) , [`messages.rateTranscribedAudio`](../../method/messages.rateTranscribedAudio/README.md) , [`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md) , [`messages.uploadEncryptedFile`](../../method/messages.uploadEncryptedFile/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
