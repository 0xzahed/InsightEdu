@extends('layouts.app')

@section('title', 'Google Drive Authorization Success')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Google Drive Authorization Successful</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ $message }}
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Refresh Token:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="refreshToken" 
                                   value="{{ $refresh_token }}" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard()">
                                <i class="fas fa-copy"></i> Copy
                            </button>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6>Next Steps:</h6>
                        <ol class="mb-0">
                            <li>Copy the refresh token above</li>
                            <li>Open your <code>.env</code> file</li>
                            <li>Replace <code>your_refresh_token_here</code> with the copied token</li>
                            <li>Save the file and restart your application</li>
                        </ol>
                    </div>
                    
                    <a href="{{ route('courses.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Back to Courses
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard() {
    const tokenField = document.getElementById('refreshToken');
    tokenField.select();
    tokenField.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(tokenField.value).then(() => {
        const btn = event.target.closest('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-success');
        
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-secondary');
        }, 2000);
    });
}
</script>
@endsection
