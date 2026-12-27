[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / TranscribedAudio

# messages.TranscribedAudio

Transcribed text from a voice message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.TranscribedAudio/](https://tl.liveproto.dev/type/messages.TranscribedAudio/)
* Telegram docs : [core.telegram.org/type/messages.TranscribedAudio](https://core.telegram.org/type/messages.TranscribedAudio)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.transcribedAudio`](../../constructor/messages.transcribedAudio/README.md) | `#cfb9d957` | Transcribed text from a voice message |

## Signature

```tl
messages.transcribedAudio#cfb9d957 flags:# pending:flags.0?true transcription_id:long text:string trial_remains_num:flags.1?int trial_remains_until_date:flags.1?int = messages.TranscribedAudio;
```

## Used by

### Returned by 2

[`messages.transcribeAudio`](../../method/messages.transcribeAudio/README.md) , [`messages.transcribeAudioFile`](../../method/messages.transcribeAudioFile/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Added
