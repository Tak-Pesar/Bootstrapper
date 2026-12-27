[Overview](../../README.md) / [Layers](../../layers.md) / Layer 109

# Layer 109

Compared with layer 108

* Date : 2020-01-23
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d0597407d8828b33c95f23b1dc5ccd2b91cd584b/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 108](../../layer/108/README.md)
* Next : [Layer 110](../../layer/110/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/109/](https://tl.liveproto.dev/layer/109/)

## Methods `+1 ~1 -2`

### Added 1

```diff
+ messages.getPollVotes#b86e380e flags:# peer:InputPeer id:int option:flags.0?bytes offset:flags.1?string limit:int = messages.VotesList;
```

[`messages.getPollVotes`](../../method/messages.getPollVotes/README.md)

### Changed 1

```diff
- upload.getFile#b15a9afc flags:# precise:flags.0?true location:InputFileLocation offset:int limit:int = upload.File;
+ upload.getFile#b15a9afc flags:# precise:flags.0?true cdn_supported:flags.1?true location:InputFileLocation offset:int limit:int = upload.File;
```

[`upload.getFile`](../../method/upload.getFile/README.md)

### Removed 2

```diff
- wallet.getKeySecretSalt#b57f346 revoke:Bool = wallet.KeySecretSalt;
- wallet.sendLiteRequest#e2c9d33e body:bytes = wallet.LiteResponse;
```

## Constructors `+6 ~4 -3`

### Added 6

```diff
+ keyboardButtonRequestPoll#bbc7515d flags:# quiz:flags.0?Bool text:string = KeyboardButton;
+ messages.votesList#823f649 flags:# count:int votes:Vector<MessageUserVote> users:Vector<User> next_offset:flags.0?string = messages.VotesList;
+ messageUserVote#a28e5559 user_id:int option:bytes date:int = MessageUserVote;
+ messageUserVoteInputOption#36377430 user_id:int date:int = MessageUserVote;
+ messageUserVoteMultiple#e8fe0de user_id:int options:Vector<bytes> date:int = MessageUserVote;
+ updateMessagePollVote#42f88f2c poll_id:long user_id:int options:Vector<bytes> = Update;
```

[`messages.votesList`](../../constructor/messages.votesList/README.md) , [`updateMessagePollVote`](../../constructor/updateMessagePollVote/README.md)

### Changed 4

```diff
- inputMediaPoll#6b3765b poll:Poll = InputMedia;
+ inputMediaPoll#abe9ca25 flags:# poll:Poll correct_answers:flags.0?Vector<bytes> = InputMedia;
- poll#d5529d06 id:long flags:# closed:flags.0?true question:string answers:Vector<PollAnswer> = Poll;
+ poll#d5529d06 id:long flags:# closed:flags.0?true public_voters:flags.1?true multiple_choice:flags.2?true quiz:flags.3?true question:string answers:Vector<PollAnswer> = Poll;
- pollAnswerVoters#3b6ddad2 flags:# chosen:flags.0?true option:bytes voters:int = PollAnswerVoters;
+ pollAnswerVoters#3b6ddad2 flags:# chosen:flags.0?true correct:flags.1?true option:bytes voters:int = PollAnswerVoters;
- pollResults#5755785a flags:# min:flags.0?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int = PollResults;
+ pollResults#c87024a2 flags:# min:flags.0?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int recent_voters:flags.3?Vector<int> = PollResults;
```

[`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`poll`](../../constructor/poll/README.md) , [`pollAnswerVoters`](../../constructor/pollAnswerVoters/README.md) , [`pollResults`](../../constructor/pollResults/README.md)

### Removed 3

```diff
- themeDocumentNotModified#483d270c = Theme;
- wallet.liteResponse#764386d7 response:bytes = wallet.LiteResponse;
- wallet.secretSalt#dd484d64 salt:bytes = wallet.KeySecretSalt;
```

## Types `+2 -2`

### Added 2

`MessageUserVote`

[`messages.VotesList`](../../type/messages.VotesList/README.md)

### Removed 2

`wallet.KeySecretSalt` , `wallet.LiteResponse`
