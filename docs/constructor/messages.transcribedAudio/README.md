[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / transcribedAudio

# messages.transcribedAudio

Transcribed text from a voice message

```tl
messages.transcribedAudio#cfb9d957 flags:# pending:flags.0?true transcription_id:long text:string trial_remains_num:flags.1?int trial_remains_until_date:flags.1?int = messages.TranscribedAudio;
```

* ID : `#cfb9d957`
* Schema : API , Layer 233
* Added : [Layer 143](../../layer/143/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.transcribedAudio/](https://tl.liveproto.dev/constructor/messages.transcribedAudio/)
* Telegram docs : [core.telegram.org/constructor/messages.transcribedAudio](https://core.telegram.org/constructor/messages.transcribedAudio)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `pending` | `true` | Flag `flags.0` | Whether the transcription is partial because audio transcription is still in progress, if set the user may receive further [updateTranscribedAudio](../../constructor/updateTranscribedAudio/README.md) updates with the updated transcription |
| `transcription_id` | `long` | Required | Transcription ID |
| `text` | `string` | Required | Transcripted text |
| `trial_remains_num` | `int` | Optional `flags.1` | For non-Premium users, this flag will be set, indicating the remaining transcriptions in the free trial period |
| `trial_remains_until_date` | `int` | Optional `flags.1` | For non-Premium users, this flag will be set, indicating the date when the trial\_remains\_num counter will be reset to the maximum value of transcribe\_audio\_trial\_weekly\_number |

## Type

[`messages.TranscribedAudio`](../../type/messages.TranscribedAudio/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 143](../../layer/143/README.md) : Added
