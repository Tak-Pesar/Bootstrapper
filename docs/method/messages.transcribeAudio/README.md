[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / transcribeAudio

# messages.transcribeAudio

Transcribe voice message

```tl
messages.transcribeAudio#269e9a49 peer:InputPeer msg_id:int = messages.TranscribedAudio;
```

* ID : `#269e9a49`
* Schema : API , Layer 233
* Added : [Layer 143](../../layer/143/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.transcribeAudio/](https://tl.liveproto.dev/method/messages.transcribeAudio/)
* Telegram docs : [core.telegram.org/method/messages.transcribeAudio](https://core.telegram.org/method/messages.transcribeAudio)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer ID where the voice message was sent |
| `msg_id` | `int` | Required | Voice message ID |

## Result

[`messages.TranscribedAudio`](../../type/messages.TranscribedAudio/README.md)

Constructors that can be returned : [`messages.transcribedAudio`](../../constructor/messages.transcribedAudio/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `MSG_VOICE_MISSING` | The specified message is not a voice message |
| 400 | `MSG_VOICE_TOO_LONG` | The specified voice message is too long to be transcribed |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |
| 400 | `TRANSCRIPTION_FAILED` | Audio transcription failed |

## Related

[`messages.transcribeAudioFile`](../../method/messages.transcribeAudioFile/README.md) , [`messages.rateTranscribedAudio`](../../method/messages.rateTranscribedAudio/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Added
