import { useContext } from "react"
import { GoogleLogin } from "react-google-login";
import HTTP from "../../api/http";
import { AuthContext } from "../../auth/AuthContext";
import { useNavigate } from "react-router";
const clientId = process.env.REACT_APP_GOOGLE_CLIENT_ID;

function LoginB ({ handleClose}) {
    const { Log } = useContext(AuthContext); 
    const navigate = useNavigate(); 
    const onSuccess = (res) => {
        HTTP.post("/RegistrarGoogle", { token: res.tokenId }).then((response) => {
            const lastPath = localStorage.getItem('lastPath') || '/';
            let data = response.data[0];
            handleClose();
            Log(data.Nombre, data.id, data.img, data.tipoUser, 1);
            navigate(lastPath,{
                replace:true
            })
            //  setNotiCarrito(response.data);
            //  setActiveNoti(true)
            //  setTimeout(() => {
            //      setActiveNoti(false)
            //  }, 5000);
        })
    }
    const onFailure = (res) => {
        console.log("error", res)
    }
    return(
        <div id="signInButton">
            <GoogleLogin
                clientId={clientId}
                buttonText="Ingresar con google"
                onSuccess={onSuccess}
                onFailure={onFailure}
                cookiePolicy={'single_host_origin'}
                isSignedIn={false}
            />
        </div>
    )
}
export default LoginB;
